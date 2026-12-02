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

namespace Webify\User\Context\Authentication\Application\Service;

use Webify\Base\Domain\Event\DomainEventPublisherInterface;
use Webify\User\Context\Authentication\Domain\Entity\Challenge;
use Webify\User\Context\Authentication\Domain\Exception\InvalidChallengeSecretException;
use Webify\User\Context\Authentication\Domain\Repository\ChallengeRepositoryInterface;
use Webify\User\Context\Authentication\Domain\ValueObject\ChallengeSecretInterface;
use Webify\User\Domain\ValueObject\UserId;

/**
 * Checks the secret a person sent back against the challenge that is waiting for them.
 *
 * This is the same second step for every kind of challenge, so a new kind of challenge does
 * not need its own checking code.
 */
final readonly class VerifyChallenge
{
	public function __construct(
		private ChallengeRepositoryInterface $repository,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Checks the secret and saves the result.
	 *
	 * 1. The challenge waiting for this person is found.
	 * 2. The secret is checked against it. A secret that does not match counts as one more
	 *    wrong attempt.
	 * 3. Either way the challenge is saved, so the number of attempts is remembered even when
	 *    the check failed, and the events it recorded are published.
	 *
	 * @throws InvalidChallengeSecretException if the secret is invalid
	 */
	public function verify(UserId $userId, ChallengeSecretInterface $secret): void
	{
		$challenge = $this->repository->getByUser($userId);

		try {
			$challenge->verify($secret);
		} catch (InvalidChallengeSecretException $exception) {
			// Save the extra attempt so that the count is remembered.
			$this->flush($challenge);

			throw $exception;
		}

		// Save the challenge now that it has been used.
		$this->flush($challenge);
	}

	/**
	 * Saves the challenge and publishes the events it recorded.
	 */
	private function flush(Challenge $challenge): void
	{
		$this->repository->persist($challenge);
		$this->eventPublisher->publish(...$challenge->getDomainEvents());
	}
}
