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

use Webify\User\Context\Authentication\Domain\Entity\Challenge;
use Webify\User\Context\Authentication\Domain\Exception\ChallengeNotFoundException;
use Webify\User\Context\Authentication\Domain\ValueObject\ChallengeId;
use Webify\User\Domain\ValueObject\UserId;

/**
 * Where authentication challenges are kept and looked up.
 *
 * The part of the code that owns challenges says what it needs done with them; the part
 * that actually stores them lives elsewhere and only has to follow this contract.
 */
interface ChallengeRepositoryInterface
{
	/**
	 * Finds the challenge with this id.
	 *
	 * @throws ChallengeNotFoundException if the challenge with the given ID is not found
	 */
	public function getById(ChallengeId $id): Challenge;

	/**
	 * Finds the challenge that is waiting for this user.
	 *
	 * @throws ChallengeNotFoundException if the challenge with the given user ID is not found
	 */
	public function getByUser(UserId $userId): Challenge;

	/**
	 * Saves the challenge so that it can be found again later.
	 */
	public function persist(Challenge $challenge): void;

	/**
	 * Removes the challenge.
	 */
	public function delete(Challenge $challenge): void;

	/**
	 * Removes the challenges of this user that have run out of time or have already been used,
	 * so that they do not pile up.
	 */
	public function deleteStale(UserId $userId): void;
}
