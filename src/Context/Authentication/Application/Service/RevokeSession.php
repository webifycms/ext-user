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
use Webify\User\Context\Authentication\Domain\Repository\SessionRepositoryInterface;
use Webify\User\Context\Authentication\Domain\ValueObject\SessionId;

/**
 * Ends a session.
 *
 * This is what happens when a person signs out. Ending a session that has already been ended
 * is quietly accepted, so a repeated sign-out never shows an error to the person.
 */
final readonly class RevokeSession
{
	public function __construct(
		private SessionRepositoryInterface $repository,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Ends the session with this id.
	 *
	 * 1. The session is found by its id.
	 * 2. The session is ended, saved, and the events it recorded are published.
	 *
	 * @param string $sessionId the unique identifier of the session to be revoked
	 */
	public function revoke(string $sessionId): void
	{
		// A session that matches no id is refused here.
		$session = $this->repository->getById(SessionId::fromString($sessionId));

		$session->revoke();
		$this->repository->persist($session);
		$this->eventPublisher->publish(...$session->getDomainEvents());
	}
}
