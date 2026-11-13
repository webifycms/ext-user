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

namespace Webify\User\Context\Authentication\Domain\ValueObject;

use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Domain\ValueObject\UserId;

/**
 * The person who has just signed in.
 *
 * It holds who they are and the moment the sign-in happened, so that a session can be
 * opened for them.
 */
final readonly class AuthenticatedUser
{
	/**
	 * Only `fromSuccessfulAuthentication()` builds this, so the moment of sign-in is always
	 * filled in.
	 *
	 * @param UserId   $userId          authenticated user ID
	 * @param DateTime $authenticatedAt timestamp of successful authentication
	 */
	private function __construct(
		private UserId $userId,
		private DateTime $authenticatedAt,
	) {}

	public function getUserId(): UserId
	{
		return $this->userId;
	}

	public function getAuthenticatedAt(): DateTime
	{
		return $this->authenticatedAt;
	}

	/**
	 * Records a successful sign-in.
	 *
	 * @param UserId $userId authenticated user ID
	 */
	public static function fromSuccessfulAuthentication(UserId $userId): self
	{
		return new self($userId, DateTime::now());
	}

	/**
	 * Flattens the signed-in person into plain values, so that it can be handed to a client.
	 *
	 * @return array<string, string>
	 */
	public function toNative(): array
	{
		return [
			'user_id'          => $this->userId->toNative(),
			'authenticated_at' => $this->authenticatedAt->defaultFormat(),
		];
	}
}
