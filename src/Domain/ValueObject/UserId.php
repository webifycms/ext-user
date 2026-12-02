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

namespace Webify\User\Domain\ValueObject;

use Webify\Base\Domain\ValueObject\AggregateId;
use Webify\User\Domain\Exception\InvalidUserIdException;

/**
 * The identifier of a single user account.
 *
 * Every part of the extension refers to a user by this id, so it lives in the shared part
 * that all of them can reach. Identity owns user accounts and is the place that decides
 * what a valid id looks like.
 */
final readonly class UserId extends AggregateId
{
	/**
	 * Called by the parent when the text is not a valid user id.
	 *
	 * The id is refused with the exception the user part expects, so callers see the same
	 * failure they would see for any other invalid id.
	 *
	 * @throws InvalidUserIdException
	 */
	protected function throwException(string $value): never
	{
		throw InvalidUserIdException::forInvalidId($value);
	}
}
