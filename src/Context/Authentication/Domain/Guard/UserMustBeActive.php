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

namespace Webify\User\Context\Authentication\Domain\Guard;

use Webify\User\Context\Authentication\Domain\Exception\AuthenticationFailedException;
use Webify\User\Domain\ValueObject\UserStatus;

/**
 * Stops an account that is not active from signing in.
 *
 * Without this an account that was closed, or that has not been activated yet, could still be
 * used to sign in.
 */
final class UserMustBeActive
{
	/**
	 * Checks that the account is active, and refuses the sign-in if it is not.
	 *
	 * @param UserStatus $status the status to be checked
	 */
	public function guard(UserStatus $status): void
	{
		if (!$status->isActive()) {
			throw AuthenticationFailedException::userNotActive();
		}
	}
}
