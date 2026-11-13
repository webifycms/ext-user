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

namespace Webify\User\Context\Authorization\Application\Query\RoleAssignment;

use Webify\User\Context\Authorization\Domain\ValueObject\SubjectId;

/**
 * Finds every role assignment given to one subject.
 */
interface FindRoleAssignmentBySubjectInterface
{
	/**
	 * Lists every assignment this subject has.
	 *
	 * @param SubjectId $subjectId the unique identifier of the subject
	 *
	 * @return RoleAssignmentCollection a collection of role assignment read models linked
	 *                                  to the specified subject
	 */
	public function find(SubjectId $subjectId): RoleAssignmentCollection;
}
