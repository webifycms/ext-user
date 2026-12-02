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

use DateTimeImmutable;
use Webify\Base\Domain\Event\DomainEventPublisherInterface;
use Webify\Base\Domain\Service\UlidGeneratorInterface;
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Authorization\Domain\Entity\{Role, RoleAssignment};
use Webify\User\Context\Authorization\Domain\Guard\DuplicateRoleAssignment;
use Webify\User\Context\Authorization\Domain\Repository\{RoleAssignmentRepositoryInterface, RoleRepositoryInterface};
use Webify\User\Context\Authorization\Domain\ValueObject\{RoleAssignmentId, RoleSlug, SubjectId, TenantId};

/**
 * Gives a person a role.
 *
 * The role can be limited to one organisation and can be given an end date, so somebody can
 * be given extra access for a while without anyone having to take it away again.
 */
final readonly class AssignRole
{
	public function __construct(
		private RoleRepositoryInterface $roleRepository,
		private RoleAssignmentRepositoryInterface $roleAssignmentRepository,
		private UlidGeneratorInterface $idGenerator,
		private DuplicateRoleAssignment $duplicateRoleAssignment,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Gives the subject the role named by the short name.
	 *
	 * 1. The subject and the organisation are turned into values that cannot be wrong.
	 * 2. The role is looked up by its short name, so an unknown name is reported straight
	 *    away.
	 * 3. The same role is refused if the subject already has it in that organisation, because
	 *    two records for one thing would leave it unclear what the person may do.
	 * 4. The assignment is created, with the end date if one was given, saved, and the events
	 *    it recorded are published.
	 *
	 * @param string                 $subjectId the ID of the subject to whom the role is assigned
	 * @param string                 $roleSlug  the slug of the role to be assigned
	 * @param null|string            $tenantId  the optional tenant ID for scoping the assignment
	 * @param null|DateTimeImmutable $expireAt  the optional expiration date and time for the assignment
	 */
	public function assign(
		string $subjectId,
		string $roleSlug,
		?string $tenantId = null,
		?DateTimeImmutable $expireAt = null
	): void {
		$subjectId  = SubjectId::fromString($subjectId);
		$role       = $this->getRole($roleSlug);
		$tenantId   = null !== $tenantId ? TenantId::fromString($tenantId) : null;

		// The same role must not be given twice in the same organisation.
		$this->duplicateRoleAssignment->guard($role->getId(), $subjectId, $tenantId);

		$expireAt   = null !== $expireAt ? DateTime::fromNative($expireAt) : null;
		$assignment = RoleAssignment::assign(
			RoleAssignmentId::fromString($this->idGenerator->generate()),
			$role->getId(),
			$subjectId,
			$tenantId,
			$expireAt
		);

		$this->roleAssignmentRepository->persist($assignment);
		$this->eventPublisher->publish(...$assignment->getDomainEvents());
	}

	/**
	 * Finds the role with this short name.
	 *
	 * An unknown name is reported as an error, so an assignment is never created for a role
	 * that does not exist.
	 *
	 * @param string $roleSlug the slug of the role to retrieve
	 *
	 * @return Role the Role object corresponding to the given slug
	 */
	private function getRole(string $roleSlug): Role
	{
		return $this->roleRepository->getBySlug(RoleSlug::fromString($roleSlug));
	}
}
