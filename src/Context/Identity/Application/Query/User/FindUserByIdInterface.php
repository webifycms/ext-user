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

namespace Webify\User\Context\Identity\Application\Query\User;

use Webify\User\Domain\ValueObject\UserId;

/**
 * Finds the user account with a given id.
 */
interface FindUserByIdInterface
{
	/**
	 * Finds the account with this id, if there is one.
	 *
	 * @param UserId $id the identifier of the user to find
	 *
	 * @return null|User the User read-model if found, or null if no user matches the given ID
	 */
	public function find(UserId $id): ?User;
}
