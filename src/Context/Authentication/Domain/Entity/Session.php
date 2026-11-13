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

namespace Webify\User\Context\Authentication\Domain\Entity;

use Webify\Base\Domain\Entity\AggregateRoot;
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Authentication\Domain\Event\{SessionWasOpened, SessionWasRefreshed, SessionWasRevoked};
use Webify\User\Context\Authentication\Domain\Exception\CannotRefreshSessionException;
use Webify\User\Context\Authentication\Domain\ValueObject\{AccessToken, RefreshToken, SessionId};
use Webify\User\Domain\ValueObject\UserId;

/**
 * One signed-in person's visit to the site.
 *
 * A session holds the two tokens that keep the person signed in — one used on every request
 * and one used to renew the first — along with the user it belongs to and the moment it runs
 * out. It also holds the rules about when a session may be renewed and when it is finished.
 */
final class Session extends AggregateRoot
{
	/**
	 * Only `open()` builds a session, so a session always starts out usable and not yet ended.
	 *
	 * @param SessionId    $id           unique session identifier
	 * @param UserId       $userId       user's identifier
	 * @param AccessToken  $accessToken  token used for accessing resources
	 * @param RefreshToken $refreshToken token used to refresh expired access tokens
	 * @param DateTime     $expiresAt    date and time when the session expires
	 * @param DateTime     $createdAt    date and time when the session was created
	 * @param bool         $revoked      indicates whether the session has been revoked. Defaults to false.
	 */
	private function __construct(
		private readonly SessionId $id,
		private readonly UserId $userId,
		private AccessToken $accessToken,
		private RefreshToken $refreshToken,
		private DateTime $expiresAt,
		private readonly DateTime $createdAt,
		private bool $revoked = false
	) {}

	public function getId(): SessionId
	{
		return $this->id;
	}

	public function getUserId(): UserId
	{
		return $this->userId;
	}

	public function getAccessToken(): AccessToken
	{
		return $this->accessToken;
	}

	public function getRefreshToken(): RefreshToken
	{
		return $this->refreshToken;
	}

	public function getExpiresAt(): DateTime
	{
		return $this->expiresAt;
	}

	public function getCreatedAt(): DateTime
	{
		return $this->createdAt;
	}

	/**
	 * Gives the session a new pair of tokens and pushes the end time further out.
	 *
	 * A session that has expired or been ended cannot be renewed, because renewing it would
	 * hand a fresh token to someone who should no longer have one.
	 */
	public function refresh(AccessToken $newAccessToken, RefreshToken $newRefreshToken, DateTime $newExpireAt): void
	{
		if ($this->isExpired() || $this->isRevoked()) {
			throw CannotRefreshSessionException::create();
		}

		$this->accessToken  = $newAccessToken;
		$this->refreshToken = $newRefreshToken;
		$this->expiresAt    = $newExpireAt;

		$this->recordDomainEvent(
			new SessionWasRefreshed(
				$this->id->toNative(),
				$this->userId->toNative(),
				$this->expiresAt->toNative(),
				$this->createdAt->toNative()
			)
		);
	}

	/**
	 * Ends the session straight away.
	 */
	public function revoke(): void
	{
		// Ending an already ended session does nothing, so a repeated request is harmless.
		if ($this->revoked) {
			return;
		}

		$this->revoked = true;

		$this->recordDomainEvent(
			new SessionWasRevoked(
				$this->id->toNative(),
				$this->userId->toNative(),
				$this->expiresAt->toNative(),
				$this->createdAt->toNative()
			)
		);
	}

	/**
	 * Whether the session has run out of time.
	 */
	public function isExpired(): bool
	{
		return DateTime::now() > $this->expiresAt;
	}

	/**
	 * Whether the session can still be used: it has neither run out of time nor been ended.
	 */
	public function isActive(): bool
	{
		return !$this->isExpired() && !$this->isRevoked();
	}

	/**
	 * Whether the session has been ended early.
	 */
	public function isRevoked(): bool
	{
		return $this->revoked;
	}

	/**
	 * Starts a session for a user who has just signed in.
	 *
	 * @param SessionId    $id           the unique identifier for the session
	 * @param UserId       $userId       the user's unique identifier
	 * @param AccessToken  $accessToken  the access token for the session
	 * @param RefreshToken $refreshToken the refresh token for the session
	 * @param DateTime     $expiresAt    the expiration date and time for the session
	 *
	 * @return Session a new session instance
	 */
	public static function open(
		SessionId $id,
		UserId $userId,
		AccessToken $accessToken,
		RefreshToken $refreshToken,
		DateTime $expiresAt
	): Session {
		$session = new self($id, $userId, $accessToken, $refreshToken, $expiresAt, DateTime::now());

		$session->recordDomainEvent(
			new SessionWasOpened(
				$session->getId()->toNative(),
				$session->getUserId()->toNative(),
				$session->getExpiresAt()->toNative(),
				$session->getCreatedAt()->toNative()
			)
		);

		return $session;
	}
}
