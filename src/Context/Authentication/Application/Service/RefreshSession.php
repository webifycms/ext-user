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

use DateTimeImmutable;
use Webify\Base\Domain\Event\DomainEventPublisherInterface;
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Authentication\Domain\Repository\SessionRepositoryInterface;
use Webify\User\Context\Authentication\Domain\ValueObject\{AccessToken, RefreshToken};

/**
 * Extends a session that is still valid.
 *
 * The person hands over the token they were given when they signed in, and gets a new pair of
 * tokens back. The old pair stops working at the same moment, so a stolen token cannot be
 * used once the real person has refreshed.
 */
final readonly class RefreshSession
{
	public function __construct(
		private SessionRepositoryInterface $repository,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Gives the session a new pair of tokens and pushes the end time further out.
	 *
	 * 1. The session is found by the token that was handed over.
	 * 2. The session is given a fresh pair of tokens and the new end time. A session that has
	 *    expired or been ended refuses this.
	 * 3. The session is saved and the events it recorded are published.
	 *
	 * @param string            $token     the refresh token used to identify the session
	 * @param DateTimeImmutable $expiresAt the new expiration date for the session
	 */
	public function refresh(string $token, DateTimeImmutable $expiresAt): void
	{
		// A token that matches no session is refused here.
		$session = $this->repository->getByRefreshToken(RefreshToken::fromString($token));

		// A session that has expired or been ended refuses to be renewed here.
		$session->refresh(AccessToken::generate(), RefreshToken::generate(), DateTime::fromNative($expiresAt));
		$this->repository->persist($session);
		$this->eventPublisher->publish(...$session->getDomainEvents());
	}
}
