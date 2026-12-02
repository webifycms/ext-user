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

namespace Webify\User\Context\Identity\Domain\Guard;

use Webify\User\Context\Identity\Domain\Exception\WeakPasswordException;
use Webify\User\Context\Identity\Domain\Policy\PasswordPolicy;

/**
 * Stops a weak password from being set on an account.
 */
final readonly class PasswordMustBeStrong
{
	public function __construct(
		private PasswordPolicy $policy
	) {}

	/**
	 * Checks the password against the policy and refuses it if any rule is broken.
	 *
	 * A weak password is easy to guess, so this is what stands between an easy password and
	 * an account that someone else can walk into.
	 *
	 * @param string $password the password to be validated
	 *
	 * @throws WeakPasswordException If the password does not meet the policy requirements:
	 *                               - Too short
	 *                               - Too long
	 *                               - Missing uppercase character
	 *                               - Missing lowercase character
	 *                               - Missing digit
	 *                               - Missing special character
	 */
	public function guard(string $password): void
	{
		$length = mb_strlen($password);

		if (!$this->policy->isSatisfiedMinimumLength($length)) {
			throw WeakPasswordException::tooShort($length);
		}

		if (!$this->policy->isSatisfiedMaximumLength($length)) {
			throw WeakPasswordException::tooLong($length);
		}

		if (!$this->policy->isSatisfiedUppercase($password)) {
			throw WeakPasswordException::missingUppercase();
		}

		if (!$this->policy->isSatisfiedLowercase($password)) {
			throw WeakPasswordException::missingLowercase();
		}

		if (!$this->policy->isSatisfiedDigit($password)) {
			throw WeakPasswordException::missingDigit();
		}

		if (!$this->policy->isSatisfiedSpecialCharacter($password)) {
			throw WeakPasswordException::missingSpecialChar();
		}
	}
}
