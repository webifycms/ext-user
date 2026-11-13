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
use Webify\User\Context\Authentication\Domain\Event\{ChallengeFailed, ChallengeVerified};
use Webify\User\Context\Authentication\Domain\Exception\{
	ChallengeVerificationFailedException,
	InvalidChallengeSecretException,
};
use Webify\User\Context\Authentication\Domain\ValueObject\{
	ChallengeCode,
	ChallengeId,
	ChallengeSecretInterface,
	ChallengeStatus,
	ChallengeToken,
	ChallengeType,
};
use Webify\User\Domain\ValueObject\UserId;

/**
 * A challenge that proves a person is who they say they are.
 *
 * A challenge is issued for a user and holds a secret: a short code sent to their email, or
 * a token sent to their phone. The person has to present that secret before the sign-in is
 * allowed to go through.
 *
 * Three rules keep this safe:
 * - A challenge that has already been checked successfully cannot be used a second time, so
 *   a secret that was captured cannot be replayed.
 * - A challenge that has run out of time cannot be checked, so a secret found later is
 *   worthless.
 * - After a set number of wrong answers the challenge is refused, so a secret cannot be
 *   guessed by trying many times.
 */
final class Challenge extends AggregateRoot
{
	/**
	 * How many wrong answers a challenge accepts before it refuses to be checked at all.
	 */
	private const int MAX_ATTEMPTS = 6;

	/**
	 * Set once the right secret has been given.
	 */
	private bool $isVerified = false;

	/**
	 * How many wrong answers have been given so far.
	 */
	private int $attempts = 0;

	/**
	 * Only `issue()` builds a challenge, so every challenge starts out waiting to be checked
	 * and holding a freshly generated secret.
	 */
	private function __construct(
		private readonly ChallengeId $id,
		private readonly UserId $userId,
		private readonly ChallengeType $type,
		private readonly ChallengeSecretInterface $secret,
		private readonly DateTime $expiresAt,
		private readonly DateTime $issuedAt,
		private ChallengeStatus $status
	) {}

	public function getId(): ChallengeId
	{
		return $this->id;
	}

	public function getUserId(): UserId
	{
		return $this->userId;
	}

	public function getType(): ChallengeType
	{
		return $this->type;
	}

	public function getSecret(): ChallengeSecretInterface
	{
		return $this->secret;
	}

	public function getExpiresAt(): DateTime
	{
		return $this->expiresAt;
	}

	public function getIssuedAt(): DateTime
	{
		return $this->issuedAt;
	}

	public function getStatus(): ChallengeStatus
	{
		return $this->status;
	}

	/**
	 * Whether the right secret has already been given.
	 */
	public function isVerified(): bool
	{
		return $this->isVerified;
	}

	/**
	 * Whether the challenge has run out of time.
	 */
	public function isExpired(): bool
	{
		return $this->expiresAt->isBefore(DateTime::now());
	}

	/**
	 * Checks the secret that was given against the one that was issued.
	 *
	 * 1. A challenge that has run out of time is refused.
	 * 2. A challenge that has already been checked successfully is refused, so a captured
	 *    secret cannot be used a second time.
	 * 3. A challenge that has had too many wrong answers is refused.
	 * 4. A wrong secret counts as one more wrong answer and is refused.
	 * 5. The right secret marks the challenge as done.
	 *
	 * @throws ChallengeVerificationFailedException if the challenge is expired, already verified,
	 *                                              or exceeds the maximum number of attempts
	 * @throws InvalidChallengeSecretException      if the secret is invalid
	 */
	public function verify(ChallengeSecretInterface $secret): void
	{
		if ($this->isExpired()) {
			throw ChallengeVerificationFailedException::forExpired($this->type->value);
		}

		if ($this->isVerified()) {
			throw ChallengeVerificationFailedException::forAlreadyVerified($this->type->value);
		}

		if (self::MAX_ATTEMPTS <= $this->attempts) {
			throw ChallengeVerificationFailedException::forMaximumAttempts($this->type->value);
		}

		if (!$this->secret->verify($secret)) {
			++$this->attempts;

			$this->recordDomainEvent(
				new ChallengeFailed(
					$this->id->toNative(),
					$this->userId->toNative(),
					$this->type->value,
					$this->attempts,
					DateTime::now()->toNative()
				)
			);

			throw InvalidChallengeSecretException::create();
		}

		$this->isVerified = true;
		$this->status     = ChallengeStatus::Completed;

		$this->recordDomainEvent(
			new ChallengeVerified(
				$this->id->toNative(),
				$this->userId->toNative(),
				$this->type->value,
				$this->expiresAt->toNative(),
				$this->issuedAt->toNative(),
				$this->status->value,
				DateTime::now()->toNative()
			)
		);
	}

	/**
	 * Creates a challenge for a user.
	 *
	 * The secret is a short code when the challenge is sent by email, and a longer token
	 * when it is sent some other way.
	 */
	public static function issue(
		ChallengeId $id,
		UserId $userId,
		ChallengeType $type,
		DateTime $expiresAt
	): self {
		$secret = $type->isCode() ? ChallengeCode::generate() : ChallengeToken::generate();

		return new self($id, $userId, $type, $secret, $expiresAt, DateTime::now(), ChallengeStatus::Pending);
	}
}
