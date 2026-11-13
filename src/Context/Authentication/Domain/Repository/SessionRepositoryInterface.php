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

namespace Webify\User\Context\Authentication\Domain\Repository;

use Webify\User\Context\Authentication\Domain\Entity\Session;
use Webify\User\Context\Authentication\Domain\Exception\SessionNotFoundException;
use Webify\User\Context\Authentication\Domain\ValueObject\{
	AccessToken,
	ChallengeSecretInterface,
	RefreshToken,
	SessionId,
};

/**
 * Where sessions are kept and looked up.
 *
 * The part of the code that owns sessions says what it needs done with them; the part that
 * actually stores them lives elsewhere and only has to follow this contract.
 */
interface SessionRepositoryInterface
{
	/**
	 * Finds the session with this id.
	 *
	 * @throws SessionNotFoundException if the session with the given ID is not found
	 */
	public function getById(SessionId $id): Session;

	/**
	 * Finds the session that this access token belongs to.
	 *
	 * @throws SessionNotFoundException if the session with the given access token is not found
	 */
	public function getByAccessToken(AccessToken $accessToken): Session;

	/**
	 * Finds the session that this refresh token belongs to.
	 *
	 * @throws SessionNotFoundException if the session with the given refresh token is not found
	 */
	public function getByRefreshToken(RefreshToken $refreshToken): Session;

	/**
	 * Saves the session so that it can be found again later.
	 */
	public function persist(Session $session): void;

	/**
	 * Removes the session.
	 */
	public function delete(Session $session): void;

	/**
	 * Removes the sessions of this user that have run out of time or have been ended, so that
	 * they do not pile up.
	 */
	public function deleteStale(ChallengeSecretInterface $userId): void;
}
