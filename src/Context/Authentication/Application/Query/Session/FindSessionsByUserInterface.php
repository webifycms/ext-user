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

namespace Webify\User\Context\Authentication\Application\Query\Session;

use Webify\User\Context\Authentication\Domain\ValueObject\ChallengeSecretInterface;

/**
 * Finds every session that belongs to one user.
 *
 * A session is the record of one signed-in browser or device. Listing them lets a user see
 * where they are signed in, and lets the site end a session they do not recognise.
 */
interface FindSessionsByUserInterface
{
	/**
	 * Lists every session of this user, including the ones that have already ended.
	 *
	 * @param ChallengeSecretInterface $userId the identifier of the user whose sessions are to be found
	 *
	 * @return SessionCollection a collection of sessions associated with the given user identifier,
	 *                           or an empty session collection if no sessions exist
	 */
	public function find(ChallengeSecretInterface $userId): SessionCollection;

	/**
	 * Lists only the sessions of this user that are still live.
	 *
	 * @param ChallengeSecretInterface $userId the identifier of the user whose active sessions are to be found
	 *
	 * @return SessionCollection a collection of active sessions associated with the given user identifier,
	 *                           or an empty session collection if no active sessions exist
	 */
	public function findActive(ChallengeSecretInterface $userId): SessionCollection;
}
