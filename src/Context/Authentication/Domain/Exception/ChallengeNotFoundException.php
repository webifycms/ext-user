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

use RuntimeException;
use Webify\Base\Contract\Exception\TranslatableExceptionInterface;
use Webify\Base\Contract\Translation\ExceptionTranslation;

/**
 * Thrown when there is no challenge to check the given code or token against.
 */
final class ChallengeNotFoundException extends RuntimeException implements TranslatableExceptionInterface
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

	public static function forId(string $id): ChallengeNotFoundException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'challenge_not_found_for_id',
				['id' => $id]
			),
			sprintf('Authentication challenge not found for id: "%s"', $id)
		);
	}

	public static function forSecret(string $token): ChallengeNotFoundException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'challenge_not_found_for_secret',
				['token' => $token]
			),
			sprintf('Authentication challenge not found for secret: "%s"', $token)
		);
	}
}
