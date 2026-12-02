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

use Webify\User\Context\Authorization\Domain\Entity\Role;
use Webify\User\Context\Authorization\Domain\Exception\RoleNotFoundException;
use Webify\User\Context\Authorization\Domain\ValueObject\{RoleId, RoleSlug};

/**
 * Where roles are kept and looked up.
 *
 * The part of the code that owns roles says what it needs done with them; the part that
 * actually stores them lives elsewhere and only has to follow this contract.
 */
interface RoleRepositoryInterface
{
	/**
	 * Finds the role with this id.
	 *
	 * @throws RoleNotFoundException if the role with the given ID is not found
	 */
	public function getById(RoleId $id): Role;

	/**
	 * Finds the role with this short name.
	 *
	 * @throws RoleNotFoundException if the role with the given slug is not found
	 */
	public function getBySlug(RoleSlug $slug): Role;

	/**
	 * Reports whether a role with this short name already exists, so a second one with the
	 * same name can be refused before it is created.
	 */
	public function isExist(RoleSlug $slug): bool;

	/**
	 * Saves the role so that it can be found again later.
	 */
	public function persist(Role $role): void;
}
