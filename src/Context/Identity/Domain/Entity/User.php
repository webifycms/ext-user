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

namespace Webify\User\Context\Identity\Domain\Entity;

use Webify\Base\Domain\Entity\AggregateRoot;
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Identity\Domain\Event\{
	UserDisplayNameWasChanged,
	UserEmailWasChanged,
	UserPasswordWasChanged,
	UserWasActivated,
	UserWasDeactivated,
	UserWasRegistered,
};
use Webify\User\Context\Identity\Domain\Exception\{
	UserAlreadyActivatedException,
	UserAlreadyDeactivatedException,
	UserCannotBeDeactivatedException,
};
use Webify\User\Context\Identity\Domain\ValueObject\{DisplayName, UserEmail};
use Webify\User\Domain\ValueObject\{PasswordHash, UserId, UserStatus};

/**
 * A user account, and everything that belongs to it.
 *
 * An account is brought into being by `register()` and from then on only changes through
 * the methods on this class. Each change records an event, so other parts of the system can
 * react to it, and the account remembers when it was created and when it was last changed.
 */
final class User extends AggregateRoot
{
	/**
	 * Only `register()` builds an account, so an account can never appear without the values
	 * it needs.
	 *
	 * @param UserId       $id           the unique identifier for the user
	 * @param UserEmail    $email        the email address of the user
	 * @param PasswordHash $passwordHash the hashed password of the user
	 * @param DisplayName  $displayName  the display name of the user
	 * @param DateTime     $createdAt    the datetime when the user was created
	 * @param DateTime     $updatedAt    the datetime when the user was last updated
	 * @param UserStatus   $status       the status indicating the user state
	 */
	private function __construct(
		private readonly UserId $id,
		private UserEmail $email,
		private PasswordHash $passwordHash,
		private DisplayName $displayName,
		private readonly DateTime $createdAt,
		private DateTime $updatedAt,
		private UserStatus $status = UserStatus::Inactive
	) {}

	public function getId(): UserId
	{
		return $this->id;
	}

	public function getEmail(): UserEmail
	{
		return $this->email;
	}

	public function getPasswordHash(): PasswordHash
	{
		return $this->passwordHash;
	}

	public function getDisplayName(): DisplayName
	{
		return $this->displayName;
	}

	public function getCreatedAt(): DateTime
	{
		return $this->createdAt;
	}

	public function getUpdatedAt(): DateTime
	{
		return $this->updatedAt;
	}

	public function getStatus(): UserStatus
	{
		return $this->status;
	}

	/**
	 * Makes the account usable.
	 *
	 * Nobody can sign in until their account has been activated, so this is the step that
	 * turns a freshly registered account into one that a person may use.
	 *
	 * @throws UserAlreadyActivatedException if the user is already active
	 */
	public function activate(): void
	{
		if ($this->status->isActive()) {
			throw UserAlreadyActivatedException::create();
		}

		$this->status    = UserStatus::Active;
		$this->updatedAt = DateTime::now();

		$this->recordDomainEvent(
			new UserWasActivated(
				$this->id->toNative(),
				$this->email->toNative(),
				$this->updatedAt->toNative()
			)
		);
	}

	/**
	 * Closes the account.
	 *
	 * Only an account that is currently active can be closed, so closing an account that was
	 * never activated, or closing one that was closed before, is refused rather than allowed
	 * to quietly do nothing.
	 *
	 * @throws UserAlreadyDeactivatedException  if the user is already deactivated
	 * @throws UserCannotBeDeactivatedException if the user is not in activate state
	 */
	public function deactivate(): void
	{
		if ($this->status->isDeactivated()) {
			throw UserAlreadyDeactivatedException::create();
		}

		if (!$this->status->isActive()) {
			throw UserCannotBeDeactivatedException::create();
		}

		$this->status    = UserStatus::Deactivated;
		$this->updatedAt = DateTime::now();

		$this->recordDomainEvent(
			new UserWasDeactivated(
				$this->id->toNative(),
				$this->email->toNative(),
				$this->updatedAt->toNative()
			)
		);
	}

	/**
	 * Sets a new email address for the account.
	 *
	 * The previous address travels along with the event, so a notice can be sent to the old
	 * address and a person can be told that their sign-in address has moved.
	 */
	public function changeEmail(UserEmail $email): void
	{
		$oldEmail        = $this->email;
		$this->email     = $email;
		$this->updatedAt = DateTime::now();

		$this->recordDomainEvent(
			new UserEmailWasChanged(
				$this->id->toNative(),
				$oldEmail->toNative(),
				$email->toNative(),
				$this->updatedAt->toNative()
			)
		);
	}

	/**
	 * Stores a new password for the account.
	 *
	 * Only the hash reaches this class; the plain password never gets this far.
	 */
	public function changePassword(PasswordHash $password): void
	{
		$this->passwordHash  = $password;
		$this->updatedAt     = DateTime::now();

		$this->recordDomainEvent(
			new UserPasswordWasChanged(
				$this->id->toNative(),
				$this->updatedAt->toNative()
			)
		);
	}

	/**
	 * Sets a new display name for the account.
	 *
	 * Nothing happens when the new name is the same as the old one, so a name that has not
	 * really changed produces no event and no notification.
	 */
	public function changeDisplayName(DisplayName $displayName): void
	{
		if ($this->displayName->equals($displayName)) {
			return;
		}

		$oldDisplayName    = $this->displayName;
		$this->displayName = $displayName;
		$this->updatedAt   = DateTime::now();

		$this->recordDomainEvent(
			new UserDisplayNameWasChanged(
				$this->id->toNative(),
				$oldDisplayName->toNative(),
				$displayName->toNative(),
				$this->updatedAt->toNative()
			)
		);
	}

	/**
	 * Creates a new account.
	 *
	 * A new account starts out inactive, which means it has to be activated before anyone can
	 * sign in with it.
	 */
	public static function register(
		UserId $id,
		UserEmail $email,
		PasswordHash $password,
		DisplayName $displayName
	): self {
		$user = new self(
			$id,
			$email,
			$password,
			$displayName,
			DateTime::now(),
			DateTime::now(),
			UserStatus::Inactive
		);

		$user->recordDomainEvent(
			new UserWasRegistered(
				$user->getId()->toNative(),
				$user->getEmail()->toNative(),
				$user->getDisplayName()->toNative(),
				$user->getCreatedAt()->toNative()
			)
		);

		return $user;
	}
}
