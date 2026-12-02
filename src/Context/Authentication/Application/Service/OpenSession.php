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
use Webify\Base\Domain\Service\UlidGeneratorInterface;
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Authentication\Domain\Entity\Session;
use Webify\User\Context\Authentication\Domain\Repository\SessionRepositoryInterface;
use Webify\User\Context\Authentication\Domain\ValueObject\{AccessToken, AuthenticatedUser, RefreshToken, SessionId};

/**
 * Starts a session for a person who has just signed in.
 *
 * A session carries the two tokens that keep the person signed in, and the moment it runs
 * out.
 *
 * @internal this class is not intended for public use, it should only be used within the Authentication strategies
 */
final readonly class OpenSession
{
	public function __construct(
		private SessionRepositoryInterface $repository,
		private UlidGeneratorInterface $idGenerator,
		private DomainEventPublisherInterface $eventPublisher
	) {}

	/**
	 * Opens a session for a user who has just signed in.
	 *
	 * 1. The session is created, with a fresh pair of tokens and the moment it runs out.
	 * 2. The session is saved and the events it recorded are published.
	 *
	 * @param AuthenticatedUser $authenticatedUser the authenticated user
	 * @param DateTimeImmutable $expiresAt         the expiration time for the session
	 */
	public function open(
		AuthenticatedUser $authenticatedUser,
		DateTimeImmutable $expiresAt
	): Session {
		$session = Session::open(
			SessionId::fromString($this->idGenerator->generate()),
			$authenticatedUser->getUserId(),
			AccessToken::generate(),
			RefreshToken::generate(),
			DateTime::fromNative($expiresAt)
		);

		$this->repository->persist($session);
		$this->eventPublisher->publish(...$session->getDomainEvents());

		return $session;
	}
}
