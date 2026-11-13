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

namespace Webify\User\Context\Authorization\Application\Query\Role;

use Webify\User\Context\Authorization\Domain\ValueObject\RoleId;

/**
 * Finds the role with a given id.
 */
interface FindRoleByIdInterface
{
	/**
	 * Finds the role with this id, if there is one.
	 *
	 * @return null|Role the Role real model if found, or null if no match is found
	 */
	public function find(RoleId $id): ?Role;
}
