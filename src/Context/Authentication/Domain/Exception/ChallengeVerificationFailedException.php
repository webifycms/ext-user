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

namespace Webify\User\Context\Authentication\Domain\Exception;

use DomainException;
use Webify\Base\Contract\Exception\TranslatableExceptionInterface;
use Webify\Base\Contract\Translation\ExceptionTranslation;

/**
 * Thrown when a challenge cannot be checked, because it has expired, has already been
 * used, or because too many wrong attempts were made.
 */
final class ChallengeVerificationFailedException extends DomainException implements TranslatableExceptionInterface
{
	/**
	 * Only the factory methods below build this, so the translation and the message always
	 * arrive in the agreed shape.
	 *
	 * @param ExceptionTranslation $translation the translation object for this exception
	 * @param string               $message     the exception message (optional)
	 */
	private function __construct(
		public readonly ExceptionTranslation $translation,
		string $message = ''
	) {
		parent::__construct($message);
	}

	public static function forExpired(string $type): ChallengeVerificationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'challenge_expired',
				['type' => $type]
			),
			sprintf('Authentication challenge verification failed due to expired %s.', $type)
		);
	}

	public static function forAlreadyVerified(string $type): ChallengeVerificationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'challenge_already_verified',
				['type' => $type]
			),
			sprintf('The authentication challenge %s has already been verified.', $type)
		);
	}

	public static function forMaximumAttempts(string $type): ChallengeVerificationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'challenge_maximum_attempts_reached',
			),
			sprintf('Maximum attempts reached for authentication challenge %s.', $type)
		);
	}
}
