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

use Webify\Base\Domain\Exception\SecureTokenGenerationFailedException;
use Webify\Base\Domain\ValueObject\SecureToken;
use Webify\User\Context\Authentication\Domain\Exception\{
	AccessTokenGenerationFailedException,
	InvalidAccessTokenException,
};

/**
 * The token that is sent on every request to show that the person is still signed in.
 */
final readonly class AccessToken extends SecureToken
{
	/**
	 * Creates a new random token.
	 *
	 * The parent class raises a general error when the computer's random source fails; this
	 * turns that into the error the sign-in part expects.
	 *
	 * @throws AccessTokenGenerationFailedException
	 */
	public static function generate(): static
	{
		try {
			return parent::generate();
		} catch (SecureTokenGenerationFailedException $exception) {
			throw AccessTokenGenerationFailedException::create($exception);
		}
	}

	/**
	 * Raises the error for a token that is too short to be safe to use.
	 *
	 * @throws InvalidAccessTokenException if the access token is invalid
	 */
	public function throwException(string $value): never
	{
		throw InvalidAccessTokenException::forInvalidAccessToken($value);
	}
}
