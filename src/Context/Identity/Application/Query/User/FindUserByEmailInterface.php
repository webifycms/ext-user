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

use Webify\User\Context\Identity\Domain\ValueObject\UserEmail;

/**
 * Finds the user account that uses a given email address.
 */
interface FindUserByEmailInterface
{
	/**
	 * Finds the account that uses this email address, if there is one.
	 *
	 * @param UserEmail $email the email of the user to find
	 *
	 * @return null|User the User read-model if found, or null if no user matches the given email
	 */
	public function find(UserEmail $email): ?User;
}
