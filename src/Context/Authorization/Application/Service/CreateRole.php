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

namespace Webify\User\Context\Authorization\Application\Service;

use Webify\Base\Domain\Event\DomainEventPublisherInterface;
use Webify\Base\Domain\Service\{SlugifyInterface, UlidGeneratorInterface};
use Webify\User\Context\Authorization\Domain\Collection\PermissionCollection;
use Webify\User\Context\Authorization\Domain\Entity\Role;
use Webify\User\Context\Authorization\Domain\Guard\RoleAlreadyExists;
use Webify\User\Context\Authorization\Domain\Repository\RoleRepositoryInterface;
use Webify\User\Context\Authorization\Domain\ValueObject\{Permission, RoleId, RoleName, RoleSlug};

/**
 * Creates a new role.
 *
 * The short name of the role is built from the vendor and the name of the role, so two
 * vendors can use the same role name without running into each other.
 *
 * This is the way in for both the roles the application installs for itself and the roles an
 * extension adds.
 */
final readonly class CreateRole
{
	public function __construct(
		private SlugifyInterface $slugify,
		private UlidGeneratorInterface $idGenerator,
		private RoleAlreadyExists $roleAlreadyExists,
		private RoleRepositoryInterface $repository,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Creates a role with the given name and permissions.
	 *
	 * 1. The name is turned into a value that cannot be wrong, and the permissions are
	 *    turned into the list the role keeps.
	 * 2. The short name of the role is built from the vendor and the name, in the form
	 *    `vendor.slug`.
	 * 3. A role with that short name is refused, because otherwise a second role would
	 *    quietly take the place of the first.
	 * 4. The role is created and saved, then the events it recorded are published.
	 *
	 * @param string $name the name of the role
	 * @param array<int, array{
	 *     scope: string,
	 *     action: string,
	 *     resource: string
	 * }> $permissions A list of permissions assigned to the role
	 * @param string $vendor the vendor use to prefx the role slug
	 *
	 * @return Role the newly created role instance
	 */
	public function create(string $name, array $permissions, string $vendor): Role
	{
		$roleName = RoleName::fromString($name);
		$fullSlug = $this->slugify->slugify($vendor) . '.' . $this->slugify->slugify($roleName->toNative());
		$roleSlug = RoleSlug::fromString($fullSlug);

		$this->roleAlreadyExists->guard($roleSlug);

		$role = Role::create(
			RoleId::fromString($this->idGenerator->generate()),
			$roleName,
			$roleSlug,
			$this->createPermissionCollection($permissions)
		);

		$this->repository->persist($role);
		$this->eventPublisher->publish(...$role->getDomainEvents());

		return $role;
	}

	/**
	 * Turns the permissions as they were given into the list the role keeps.
	 *
	 * @param array<int, array{
	 *     scope: string,
	 *     action: string,
	 *     resource: string
	 * }> $permissions The array of permissions in their native form
	 */
	private function createPermissionCollection(array $permissions): PermissionCollection
	{
		$objects = [];

		foreach ($permissions as $permission) {
			$objects[] = Permission::fromNative($permission);
		}

		return PermissionCollection::from($objects);
	}
}
