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

use Webify\User\Context\Authentication\Domain\ValueObject\SessionId;

/**
 * Finds the session with a given id.
 */
interface FindSessionByIdInterface
{
	/**
	 * Finds the session with this id, if there is one.
	 *
	 * @param SessionId $id the identifier of the session to find
	 *
	 * @return null|Session the session if found, or null if no session matches the given identifier
	 */
	public function find(SessionId $id): ?Session;
}
