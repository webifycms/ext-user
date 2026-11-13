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

namespace Webify\User\Context\Authentication\Application\Strategy;

use Webify\Base\Domain\Contract\Authentication\{CredentialsInterface, StrategyInterface, UserCredentials};
use Webify\User\Context\Authentication\Application\Service\IssueChallenge;
use Webify\User\Context\Authentication\Domain\Service\ChallengeSecretDeliveryInterface;
use Webify\User\Context\Authentication\Domain\ValueObject\{ChallengeCode, ChallengeType};
use Webify\User\Domain\ValueObject\UserId;

/**
 * Signs a person in with a short code, sent by email or any other channel.
 *
 * The person types the code back in, and the challenge-based service checks it.
 */
final readonly class ChallengeCodeStrategy implements StrategyInterface
{
	public function __construct(
		private IssueChallenge $issueChallenge,
		private ChallengeSecretDeliveryInterface $delivery,
	) {}

	/**
	 * {@inheritDoc}
	 */
	public function getIdentifier(): string
	{
		return 'challenge_code';
	}

	/**
	 * {@inheritDoc}
	 */
	public function isSupported(CredentialsInterface $credentials): bool
	{
		return $this->getIdentifier() === $credentials->getStrategyIdentifier();
	}

	/**
	 * {@inheritDoc}
	 */
	public function initiate(
		CredentialsInterface $requestCredentials,
		UserCredentials $userCredentials
	): void {
		$type      = ChallengeType::Code;
		$userId    = UserId::fromString($userCredentials->id);
		$challenge = $this->issueChallenge->issue($userId, $type);

		/** @var ChallengeCode $challengeCode */
		$challengeCode = $challenge->getSecret();

		// Send the code to the person.
		$this->delivery->deliver($userId, $type->value, $challengeCode->toNative());
	}
}
