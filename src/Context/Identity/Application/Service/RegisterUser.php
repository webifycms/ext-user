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
use Webify\Base\Domain\Service\UlidGeneratorInterface;
use Webify\User\Context\Identity\Domain\Entity\User;
use Webify\User\Context\Identity\Domain\Guard\{EmailMustBeUnique, PasswordMustBeStrong};
use Webify\User\Context\Identity\Domain\Repository\UserRepositoryInterface;
use Webify\User\Context\Identity\Domain\ValueObject\{DisplayName, UserEmail};
use Webify\User\Domain\ValueObject\{PasswordHash, UserId};

/**
 * Creates a new user account.
 *
 * This is the only place an account is put together, so all the checks happen here and in
 * the right order, before anything is written down.
 */
final readonly class RegisterUser
{
	public function __construct(
		private PasswordHasherInterface $passwordHasher,
		private UserRepositoryInterface $repository,
		private EmailMustBeUnique $emailMustBeUnique,
		private PasswordMustBeStrong $passwordMustBeStrong,
		private UlidGeneratorInterface $ulidGenerator,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Creates a new account from the details a person gave.
	 *
	 * 1. The email address is checked, so no second account can be created for it.
	 * 2. The password is checked against the strength rules, so a weak one is refused.
	 * 3. The password is hashed, so the plain version is never stored.
	 * 4. The account is created and saved, then the events it recorded are published.
	 *
	 * Without the first two steps a signup could produce a duplicate address or a password
	 * that is easy to guess.
	 *
	 * @param string $email       the email of the user to register
	 * @param string $password    the password of the user to register
	 * @param string $displayName the display name of the user to register
	 */
	public function register(string $email, string $password, string $displayName): void
	{
		$userEmail = UserEmail::fromString($email);

		$this->emailMustBeUnique->guard($userEmail);
		$this->passwordMustBeStrong->guard($password);

		$hashedPassword = $this->passwordHasher->hash($password);
		$user           = User::register(
			UserId::fromString($this->ulidGenerator->generate()),
			$userEmail,
			PasswordHash::fromHash($hashedPassword),
			DisplayName::fromString($displayName)
		);

		$this->repository->persist($user);
		$this->eventPublisher->publish(...$user->getDomainEvents());
	}
}
