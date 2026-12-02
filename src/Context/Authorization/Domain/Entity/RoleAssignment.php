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
use Webify\User\Context\Authorization\Domain\Event\RoleAssigned;
use Webify\User\Context\Authorization\Domain\ValueObject\{RoleAssignmentId, RoleId, SubjectId, TenantId};

/**
 * The link between a person and a role they have been given.
 *
 * The link can be limited to one organisation — a tenant is a separate organisation sharing
 * the same installation — or left open to the whole site. An assignment that says "editor
 * in Acme" must not grant anything in another tenant.
 *
 * The link can also carry an end date, which makes temporary extra access possible without
 * anyone having to remember to take it away again.
 */
final class RoleAssignment extends AggregateRoot
{
	/**
	 * Only `assign()` builds a role assignment, so every link starts out valid and is
	 * recorded as having been made.
	 *
	 * @param RoleAssignmentId $id        unique identifier for the role assignment
	 * @param RoleId           $roleId    identifier of the associated role
	 * @param SubjectId        $subjectId identifier of the subject tied to the role assignment
	 * @param null|TenantId    $tenantId  optional identifier for the tenant
	 * @param null|DateTime    $expiresAt optional expiration date for the role assignment, if null it will never expire
	 */
	private function __construct(
		private readonly RoleAssignmentId $id,
		private readonly RoleId $roleId,
		private readonly SubjectId $subjectId,
		private readonly ?TenantId $tenantId= null,
		private readonly ?DateTime $expiresAt = null
	) {}

	public function getId(): RoleAssignmentId
	{
		return $this->id;
	}

	public function getRoleId(): RoleId
	{
		return $this->roleId;
	}

	public function getSubjectId(): SubjectId
	{
		return $this->subjectId;
	}

	public function getTenantId(): ?TenantId
	{
		return $this->tenantId;
	}

	public function getExpiresAt(): ?DateTime
	{
		return $this->expiresAt;
	}

	/**
	 * Reports whether this assignment applies in the given organisation.
	 *
	 * An assignment with no organisation of its own applies everywhere. An assignment that
	 * names one organisation applies only there, and never in a context that has none.
	 */
	public function isApplicableFor(?TenantId $tenantId): bool
	{
		// No organisation of its own, so it applies everywhere.
		if (null === $this->tenantId) {
			return true;
		}

		// The assignment is limited to one organisation, and the caller is not in one.
		if (null === $tenantId) {
			return false;
		}

		return $this->tenantId->equals($tenantId);
	}

	/**
	 * Reports whether the assignment has passed its end date.
	 *
	 * An assignment with no end date never expires.
	 */
	public function isExpired(): bool
	{
		if (null === $this->expiresAt) {
			return false;
		}

		return $this->expiresAt->isBefore(DateTime::now());
	}

	/**
	 * Gives a subject a role and records that it was given.
	 */
	public static function assign(
		RoleAssignmentId $id,
		RoleId $roleId,
		SubjectId $subjectId,
		?TenantId $tenantId = null,
		?DateTime $expiresAt = null
	): self {
		$roleAssignment = new self($id, $roleId, $subjectId, $tenantId, $expiresAt);

		$roleAssignment->recordDomainEvent(
			new RoleAssigned(
				$roleAssignment->getId()->toNative(),
				$roleAssignment->getRoleId()->toNative(),
				$roleAssignment->getSubjectId()->toNative(),
				$roleAssignment->getTenantId()?->toNative(),
				$roleAssignment->getExpiresAt()?->toNative(),
				DateTime::now()->toNative()
			)
		);

		return $roleAssignment;
	}
}
