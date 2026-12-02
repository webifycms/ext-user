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

/**
 * Finds every role.
 *
 * The result is a list of read models, which are plain summaries of the roles that are safe
 * to show in a list.
 */
interface FindAllRolesInterface
{
	/**
	 * Lists every role.
	 *
	 * @return RoleCollection the collection containing all Role models
	 */
	public function findAll(): RoleCollection;
}
