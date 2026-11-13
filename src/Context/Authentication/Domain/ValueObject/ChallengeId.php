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

namespace Webify\User\Context\Authentication\Domain\ValueObject;

use Webify\Base\Domain\ValueObject\AggregateId;
use Webify\User\Context\Authentication\Domain\Exception\InvalidChallengeIdException;

/**
 * The identifier of a single authentication challenge.
 */
final readonly class ChallengeId extends AggregateId
{
	/**
	 * Called by the parent when the text is not a valid challenge id.
	 *
	 * @throws InvalidChallengeIdException
	 */
	protected function throwException(string $value): never
	{
		throw InvalidChallengeIdException::forInvalidId($value);
	}
}
