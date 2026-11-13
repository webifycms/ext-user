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

use Webify\Base\Domain\Event\DomainEventPublisherInterface;
use Webify\User\Context\Identity\Domain\Guard\EmailMustBeUnique;
use Webify\User\Context\Identity\Domain\Repository\UserRepositoryInterface;
use Webify\User\Context\Identity\Domain\ValueObject\UserEmail;
use Webify\User\Domain\ValueObject\UserId;

/**
 * Changes the email address on a user account.
 *
 * The new address is checked before the change is made, so an address that is already in use
 * cannot quietly take over an account.
 */
final readonly class UpdateUserEmail
{
	public function __construct(
		private EmailMustBeUnique $emailMustBeUnique,
		private UserRepositoryInterface $repository,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Points the account at a new email address.
	 *
	 * 1. The account is looked up by its id.
	 * 2. The new address is checked, so it cannot be one that another account already uses.
	 * 3. The account is changed and saved, then the events it recorded are published.
	 *
	 * Without step 2 two accounts could end up sharing one address, and the site would have
	 * no way of telling which account a sign-in belongs to.
	 *
	 * @param string $userId       the unique identifier of the user
	 * @param string $newUserEmail the user's new email for change
	 */
	public function update(string $userId, string $newUserEmail): void
	{
		$user  = $this->repository->getById(UserId::fromString($userId));
		$email = UserEmail::fromString($newUserEmail);

		$this->emailMustBeUnique->guard($email);

		$user->changeEmail($email);
		$this->repository->persist($user);
		$this->eventPublisher->publish(...$user->getDomainEvents());
	}
}
