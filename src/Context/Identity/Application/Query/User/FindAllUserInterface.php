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

namespace Webify\User\Context\Identity\Application\Query\User;

/**
 * Finds every user account.
 *
 * The result is a list of read models, which are plain summaries of the accounts that are
 * safe to show in a list.
 */
interface FindAllUserInterface
{
	/**
	 * Lists every user account.
	 *
	 * @return UserCollection a collection containing all user-read models
	 */
	public function findAll(): UserCollection;
}
