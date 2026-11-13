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

use Webify\User\Context\Identity\Domain\Exception\EmailMustBeUniqueException;
use Webify\User\Context\Identity\Domain\Repository\UserRepositoryInterface;
use Webify\User\Context\Identity\Domain\ValueObject\UserEmail;

/**
 * Stops a second account from being created with an email address that is already in use.
 */
final readonly class EmailMustBeUnique
{
	public function __construct(
		private UserRepositoryInterface $repository
	) {}

	/**
	 * Checks that no account already uses this email address.
	 *
	 * Without this check two accounts could share one address, and the site would have no way
	 * of telling which of them a sign-in belongs to.
	 *
	 * @throws EmailMustBeUniqueException
	 */
	public function guard(UserEmail $email): void
	{
		if ($this->repository->isExists($email)) {
			throw EmailMustBeUniqueException::create((string) $email);
		}
	}
}
