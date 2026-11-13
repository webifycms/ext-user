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

use Webify\Base\Domain\Contract\Authorization\{AuthorizableResourceInterface, AuthorizableSubjectInterface};
use Webify\Base\Domain\Exception\AccessDeniedException;
use Webify\User\Context\Authorization\Domain\Service\Authorization;

/**
 * Answers whether a person may do something, and stops the action when they may not.
 */
final readonly class CheckAccess
{
	public function __construct(
		private Authorization $authorization
	) {}

	/**
	 * Reports whether the subject may perform the action on the resource.
	 *
	 * @param string                        $action   the action being performed
	 * @param AuthorizableSubjectInterface  $subject  the subject performing the action
	 * @param AuthorizableResourceInterface $resource the resource being accessed
	 *
	 * @return bool true if access is allowed, false otherwise
	 */
	public function isAllowed(
		string $action,
		AuthorizableSubjectInterface $subject,
		AuthorizableResourceInterface $resource
	): bool {
		return $this->authorization->authorize($action, $subject, $resource);
	}

	/**
	 * Stops the action unless the subject is allowed to perform it.
	 *
	 * The error that is raised names the action, the subject and the resource, so the log
	 * says what was refused.
	 *
	 * @param string                        $action   the action being performed
	 * @param AuthorizableSubjectInterface  $subject  the subject performing the action
	 * @param AuthorizableResourceInterface $resource the resource being accessed
	 *
	 * @throws AccessDeniedException if access is denied
	 */
	public function denyUnless(
		string $action,
		AuthorizableSubjectInterface $subject,
		AuthorizableResourceInterface $resource
	): void {
		if (!$this->authorization->authorize($action, $subject, $resource)) {
			throw AccessDeniedException::deniedFor($action, $subject->subjectId(), $resource->resourceId());
		}
	}
}
