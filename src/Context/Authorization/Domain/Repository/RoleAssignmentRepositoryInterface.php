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

namespace Webify\User\Context\Authorization\Domain\Repository;

use Webify\User\Context\Authorization\Domain\Collection\RoleAssignmentCollection;
use Webify\User\Context\Authorization\Domain\Entity\RoleAssignment;
use Webify\User\Context\Authorization\Domain\Exception\RoleAssignmentNotFoundException;
use Webify\User\Context\Authorization\Domain\ValueObject\{RoleAssignmentId, RoleId, SubjectId, TenantId};

/**
 * Where role assignments are kept and looked up.
 *
 * The part of the code that owns assignments says what it needs done with them; the part
 * that actually stores them lives elsewhere and only has to follow this contract.
 */
interface RoleAssignmentRepositoryInterface
{
	/**
	 * Finds the assignment with this id.
	 *
	 * @param RoleAssignmentId $id the unique identifier of the RoleAssignment
	 *
	 * @return RoleAssignment the RoleAssignment object associated with the given identifier
	 *
	 * @throws RoleAssignmentNotFoundException if the RoleAssignment with the given identifier is not found
	 */
	public function getById(RoleAssignmentId $id): RoleAssignment;

	/**
	 * Lists every assignment that gives out this role.
	 *
	 * @param RoleId $roleId the ID of the role
	 *
	 * @return RoleAssignmentCollection a collection of RoleAssignment objects associated with the given role ID
	 */
	public function getByRoleId(RoleId $roleId): RoleAssignmentCollection;

	/**
	 * Lists every assignment this subject has.
	 *
	 * @param SubjectId $subjectId the ID of the subject
	 *
	 * @return RoleAssignmentCollection a collection of RoleAssignment objects associated with the given subject ID
	 */
	public function getBySubjectId(SubjectId $subjectId): RoleAssignmentCollection;

	/**
	 * Reports whether the subject already has this role in the given organisation.
	 *
	 * @param RoleId        $roleId    the ID of the role
	 * @param SubjectId     $subjectId the ID of the subject
	 * @param null|TenantId $tenantId  the ID of the tenant, if applicable
	 *
	 * @return bool true if a role assignment exists, false otherwise
	 */
	public function isExists(RoleId $roleId, SubjectId $subjectId, ?TenantId $tenantId): bool;

	/**
	 * Saves the assignment so that it can be found again later.
	 *
	 * @param RoleAssignment $roleAssignment the RoleAssignment object to be saved
	 */
	public function persist(RoleAssignment $roleAssignment): void;

	/**
	 * Removes the assignment, so the subject no longer has the role.
	 *
	 * @param RoleAssignment $roleAssignment the role assignment instance to be deleted
	 */
	public function delete(RoleAssignment $roleAssignment): void;
}
