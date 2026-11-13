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
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Authorization\Domain\Event\RoleRevoked;
use Webify\User\Context\Authorization\Domain\Exception\RoleAssignmentNotFoundException;
use Webify\User\Context\Authorization\Domain\Repository\RoleAssignmentRepositoryInterface;
use Webify\User\Context\Authorization\Domain\ValueObject\RoleAssignmentId;

/**
 * Takes a role away from a person.
 *
 * The assignment is removed by its own id, so a person who has the role in one organisation
 * is not affected by removing it in another.
 */
final readonly class RevokeRole
{
	public function __construct(
		private RoleAssignmentRepositoryInterface $roleAssignmentRepository,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Removes the assignment with this id, so the subject no longer has the role.
	 *
	 * 1. The assignment is looked up by its id.
	 * 2. It is removed, and the event recording the removal is published.
	 *
	 * An assignment that is not there is quietly ignored, so the same request sent twice does
	 * no harm and callers do not have to check first.
	 *
	 * @param string $roleAssignmentId the ID of the role assignment to be revoked
	 */
	public function revoke(string $roleAssignmentId): void
	{
		$id = RoleAssignmentId::fromString($roleAssignmentId);

		try {
			$assignment = $this->roleAssignmentRepository->getById($id);

			$this->roleAssignmentRepository->delete($assignment);

			$this->eventPublisher->publish(
				new RoleRevoked(
					$id->toNative(),
					$assignment->getRoleId()->toNative(),
					$assignment->getSubjectId()->toNative(),
					$assignment->getTenantId()?->toNative(),
					$assignment->getExpiresAt()?->toNative(),
					DateTime::now()->toNative()
				)
			);
		} catch (RoleAssignmentNotFoundException) {
			// Nothing to remove, so there is nothing to report.
			return;
		}
	}
}
