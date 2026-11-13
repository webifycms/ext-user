<?php

/**
 * The file is part of the "webifycms/ext-user", WebifyCMS extension package.
 *
 * @see https://webifycms.com/extension/user
 *
 * @copyright Copyright (c) 2023 - Present WebifyCMS
 * @license https://webifycms.com/license
 * @author Mohammed Shifreen <mshifreen@gmail.com>
 */
declare(strict_types=1);

namespace Webify\User\Context\Authorization\Domain\Entity;

use Webify\Base\Domain\Entity\AggregateRoot;
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Authorization\Domain\Collection\PermissionCollection;
use Webify\User\Context\Authorization\Domain\Event\{PermissionGranted, PermissionRevoked, RoleCreated};
use Webify\User\Context\Authorization\Domain\Exception\SystemRoleModificationException;
use Webify\User\Context\Authorization\Domain\ValueObject\{Permission, RoleId, RoleName, RoleSlug};

/**
 * A named bundle of permissions that can be given to people.
 *
 * The role holds the list of things it allows, and it is the role itself that decides
 * whether one of them applies. That way no caller has to walk the list and compare the
 * entries itself — it simply asks the role whether it permits the action.
 *
 * A role can be marked as a system role. Those are the roles the application itself relies
 * on, such as Super Admin, and they cannot be changed afterwards, because breaking them
 * would break the application.
 */
final class Role extends AggregateRoot
{
	/**
	 * Only `create()` builds a role, so a role always starts out with a valid name, slug and
	 * permission list.
	 */
	private function __construct(
		private readonly RoleId $id,
		private RoleName $name,
		private RoleSlug $slug,
		private PermissionCollection $permissions,
		private bool $isSystemRole
	) {}

	public function getId(): RoleId
	{
		return $this->id;
	}

	public function getName(): RoleName
	{
		return $this->name;
	}

	public function getSlug(): RoleSlug
	{
		return $this->slug;
	}

	public function getPermissions(): PermissionCollection
	{
		return $this->permissions;
	}

	public function isSystemRole(): bool
	{
		return $this->isSystemRole;
	}

	/**
	 * Adds a permission to the role, so the role now allows it.
	 *
	 * System roles are refused here, because the application depends on exactly what they
	 * allow.
	 */
	public function grant(Permission $permission): void
	{
		$this->guardSystemRole();

		$this->permissions = $this->permissions->with($permission);

		$this->recordDomainEvent(
			new PermissionGranted(
				$this->id->toNative(),
				$this->name->toNative(),
				(string) $this->slug,
				(string) $permission,
				DateTime::now()->toNative()
			)
		);
	}

	/**
	 * Takes a permission away from the role, so the role no longer allows it.
	 *
	 * System roles are refused here, because the application depends on exactly what they
	 * allow.
	 */
	public function revoke(Permission $permission): void
	{
		$this->guardSystemRole();

		$this->permissions = $this->permissions->without(
			fn (Permission $existingPermission): bool => $existingPermission->equals($permission)
		);

		$this->recordDomainEvent(
			new PermissionRevoked(
				$this->id->toNative(),
				$this->name->toNative(),
				(string) $this->slug,
				(string) $permission,
				DateTime::now()->toNative()
			)
		);
	}

	/**
	 * Reports whether the role allows this action on this kind of resource.
	 *
	 * A permission written with a star matches anything in that place, so a role holding
	 * "everything" answers yes for every scope, action and resource.
	 */
	public function allows(string $scope, string $action, string $resource): bool
	{
		foreach ($this->permissions as $permission) {
			if ($permission->matches($scope, $action, $resource)) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Creates a new role and records that it was created.
	 */
	public static function create(
		RoleId $id,
		RoleName $name,
		RoleSlug $slug,
		PermissionCollection $permissions,
		bool $isSystemRole = false
	): self {
		$role = new self($id, $name, $slug, $permissions, $isSystemRole);

		$role->recordDomainEvent(
			new RoleCreated(
				$role->getId()->toNative(),
				$role->getName()->toNative(),
				(string) $role->getSlug(),
				array_map(
					static fn (Permission $permission): array => $permission->toNative(),
					$role->getPermissions()->toArray()
				),
				$role->isSystemRole(),
				DateTime::now()->toNative()
			)
		);

		return $role;
	}

	/**
	 * Stops the change when the role is one the application depends on.
	 *
	 * @throws SystemRoleModificationException if the role is a system role
	 */
	private function guardSystemRole(): void
	{
		if ($this->isSystemRole) {
			throw SystemRoleModificationException::forSystemRole($this->name->toNative());
		}
	}
}
