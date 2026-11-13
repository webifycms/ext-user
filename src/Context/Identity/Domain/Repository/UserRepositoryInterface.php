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

namespace Webify\User\Context\Identity\Domain\Repository;

use Webify\User\Context\Identity\Domain\Entity\User;
use Webify\User\Context\Identity\Domain\Exception\UserNotFoundException;
use Webify\User\Context\Identity\Domain\ValueObject\UserEmail;
use Webify\User\Domain\ValueObject\UserId;

/**
 * Where user accounts are kept and looked up.
 *
 * The part of the code that owns user accounts says what it needs done with them; the part
 * that actually stores them lives elsewhere and only has to follow this contract.
 */
interface UserRepositoryInterface
{
	/**
	 * Finds the account with this id.
	 *
	 * @throws UserNotFoundException if the user is not found
	 */
	public function getById(UserId $id): User;

	/**
	 * Finds the account with this email address.
	 *
	 * @throws UserNotFoundException if the user is not found
	 */
	public function getByEmail(UserEmail $email): User;

	/**
	 * Reports whether any account already uses this email address, so that a second account
	 * can be refused before it is created.
	 */
	public function isExists(UserEmail $email): bool;

	/**
	 * Saves the account so that it can be found again later.
	 *
	 * @param User $user the user entity to be persisted
	 */
	public function persist(User $user): void;
}
