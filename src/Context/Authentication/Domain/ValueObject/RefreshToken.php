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
	InvalidRefreshTokenException,
	RefreshTokenGenerationFailedException,
};

/**
 * The token that is handed over to get a fresh pair of tokens once the first one has run
 * out.
 */
final readonly class RefreshToken extends SecureToken
{
	/**
	 * Creates a new random token.
	 *
	 * The parent class raises a general error when the computer's random source fails; this
	 * turns that into the error the sign-in part expects.
	 *
	 * @throws RefreshTokenGenerationFailedException
	 */
	public static function generate(): static
	{
		try {
			return parent::generate();
		} catch (SecureTokenGenerationFailedException $exception) {
			throw RefreshTokenGenerationFailedException::create($exception);
		}
	}

	/**
	 * Raises the error for a token that is too short to be safe to use.
	 *
	 * @throws InvalidRefreshTokenException if the access token is invalid
	 */
	public function throwException(string $value): never
	{
		throw InvalidRefreshTokenException::forInvalidRefreshToken($value);
	}
}
