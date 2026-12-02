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
	ChallengeTokenGenerationFailedException,
	InvalidChallengeTokenException,
};

/**
 * A long random token, used as the secret in a challenge that is finished by opening a link.
 */
final readonly class ChallengeToken extends SecureToken implements ChallengeSecretInterface
{
	/**
	 * Creates a new random token.
	 *
	 * The parent class raises a general error when the computer's random source fails; this
	 * turns that into the error the sign-in part expects.
	 *
	 * @throws ChallengeTokenGenerationFailedException
	 */
	public static function generate(): static
	{
		try {
			return parent::generate();
		} catch (SecureTokenGenerationFailedException $exception) {
			throw ChallengeTokenGenerationFailedException::create($exception);
		}
	}

	/**
	 * Raises the error for a token that is too short to be safe to use.
	 */
	public function throwException(string $value): never
	{
		throw InvalidChallengeTokenException::forInvalidToken($value);
	}

	/**
	 * {@inheritDoc}
	 */
	public function verify(ChallengeSecretInterface $secret): bool
	{
		if (!$secret instanceof self) {
			return false;
		}

		return $this->equals($secret);
	}
}
