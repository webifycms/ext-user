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

namespace Webify\User\Context\Identity\Domain\ValueObject;

use Webify\Base\Domain\ValueObject\Email;
use Webify\User\Context\Identity\Domain\Exception\InvalidUserEmailException;

/**
 * The email address of a user account.
 *
 * This is the address a person signs in with, so the shared email rules already cover it.
 * No extra rules of its own are added on top.
 */
final readonly class UserEmail extends Email
{
	/**
	 * {@inheritDoc}
	 *
	 * The shared email type leaves room for extra rules of its own. A user email needs none,
	 * so there is nothing to check here.
	 */
	protected function validateDomainRules(string $value): void {}

	/**
	 * {@inheritDoc}
	 */
	protected function throwException(string $value): never
	{
		throw InvalidUserEmailException::forInvalidEmail($value);
	}
}
