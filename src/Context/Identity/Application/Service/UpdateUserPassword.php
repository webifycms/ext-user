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

namespace Webify\User\Context\Identity\Application\Service;

use Webify\Base\Domain\Contract\Identity\Service\PasswordHasherInterface;
use Webify\Base\Domain\Event\DomainEventPublisherInterface;
use Webify\User\Context\Identity\Domain\Exception\CurrentPasswordNotMatchedException;
use Webify\User\Context\Identity\Domain\Guard\PasswordMustBeStrong;
use Webify\User\Context\Identity\Domain\Repository\UserRepositoryInterface;
use Webify\User\Domain\ValueObject\{PasswordHash, UserId};

/**
 * Changes the password on a user account.
 *
 * The current password has to be confirmed first, so that someone who has found an open
 * session cannot lock the owner out by setting a password of their own.
 */
final readonly class UpdateUserPassword
{
	public function __construct(
		private PasswordHasherInterface $passwordHasher,
		private UserRepositoryInterface $repository,
		private PasswordMustBeStrong $passwordMustBeStrong,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Sets a new password once the current one has been confirmed.
	 *
	 * 1. The account is looked up by its id.
	 * 2. The current password is checked against the stored one.
	 * 3. The new password is checked against the strength rules.
	 * 4. The new password is hashed, the account is changed and saved, and the events it
	 *    recorded are published.
	 *
	 * Without step 2 anyone holding an open session could take the account over.
	 *
	 * @param string $userId          the unique identifier of the user
	 * @param string $currentPassword the user's current password for verification
	 * @param string $newPassword     the new password to be set for the user
	 *
	 * @throws CurrentPasswordNotMatchedException if the current password does not match the stored one
	 */
	public function update(string $userId, string $currentPassword, string $newPassword): void
	{
		$user = $this->repository->getById(UserId::fromString($userId));

		if (!$this->passwordHasher->verify($currentPassword, $user->getPasswordHash()->toNative())) {
			throw CurrentPasswordNotMatchedException::create();
		}

		$this->passwordMustBeStrong->guard($newPassword);

		$passwordHash = PasswordHash::fromHash($this->passwordHasher->hash($newPassword));

		$user->changePassword($passwordHash);
		$this->repository->persist($user);
		$this->eventPublisher->publish(...$user->getDomainEvents());
	}
}
