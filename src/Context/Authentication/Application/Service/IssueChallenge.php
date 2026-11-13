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

use DateInvalidTimeZoneException;
use DateMalformedStringException;
use DateTimeImmutable;
use DateTimeZone;
use Webify\Base\Domain\Event\DomainEventPublisherInterface;
use Webify\Base\Domain\Exception\DateTimeException;
use Webify\Base\Domain\Service\UlidGeneratorInterface;
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Authentication\Domain\Entity\Challenge;
use Webify\User\Context\Authentication\Domain\Repository\ChallengeRepositoryInterface;
use Webify\User\Context\Authentication\Domain\ValueObject\{ChallengeId, ChallengeType};
use Webify\User\Domain\ValueObject\UserId;

/**
 * Creates a challenge and saves it.
 *
 * Any challenge left over from an earlier attempt is cleared away first, so the stored
 * challenges do not pile up for the same person.
 *
 * How long a challenge stays usable is set here, in one place. If it ever needs to differ
 * per tenant or per installation, these numbers should become a separate piece of the code
 * that is handed in.
 */
final readonly class IssueChallenge
{
	/**
	 * How many minutes a challenge stays usable.
	 */
	private const int CHALLENGE_TTL_MINUTES = 10;

	public function __construct(
		private UlidGeneratorInterface $idGenerator,
		private ChallengeRepositoryInterface $repository,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Creates a challenge for a user and saves it.
	 *
	 * 1. Any challenge left over from an earlier attempt is cleared away.
	 * 2. A new challenge is created, with a fresh secret.
	 * 3. The challenge is saved and the events it recorded are published.
	 *
	 * @param UserId        $userId the user ID to issue the challenge for
	 * @param ChallengeType $type   the type of the challenge @see ChallengeType
	 *
	 * @return Challenge the issued challenge
	 */
	public function issue(UserId $userId, ChallengeType $type): Challenge
	{
		$this->repository->deleteStale($userId);

		$challenge = Challenge::issue(
			ChallengeId::fromString($this->idGenerator->generate()),
			$userId,
			$type,
			$this->expiryFromNow()
		);

		$this->repository->persist($challenge);
		$this->eventPublisher->publish(...$challenge->getDomainEvents());

		return $challenge;
	}

	/**
	 * Works out the moment the challenge stops working, which is the time now plus the number
	 * of minutes set above.
	 *
	 * @throws DateTimeException if the DateTime object cannot be created
	 */
	private function expiryFromNow(): DateTime
	{
		$datetime = sprintf('+%d minutes', self::CHALLENGE_TTL_MINUTES);

		try {
			return DateTime::fromNative(new DateTimeImmutable($datetime, new DateTimeZone('UTC')));
		} catch (DateInvalidTimeZoneException $exception) {
			throw DateTimeException::forInvalidTimezone(value: 'UTC', previous: $exception);
		} catch (DateMalformedStringException $exception) {
			throw DateTimeException::forInvalidDatetime(value: $datetime, previous: $exception);
		}
	}
}
