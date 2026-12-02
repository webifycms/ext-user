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
use Throwable;
use Webify\Base\Contract\Exception\TranslatableExceptionInterface;
use Webify\Base\Contract\Translation\ExceptionTranslation;

/**
 * Thrown when the code that proves a person owns an email address could not be created.
 */
final class ChallengeCodeGenerationFailedException extends RuntimeException implements TranslatableExceptionInterface
{
	/**
	 * Only the factory methods below build this, so the translation and the message always
	 * arrive in the agreed shape.
	 *
	 * @param ExceptionTranslation $translation the translation object for this exception
	 * @param string               $message     the exception message (optional)
	 * @param Throwable            $previous    the previous throwable used for the exception chaining (optional)
	 */
	private function __construct(
		public readonly Throwable $previous,
		public readonly ExceptionTranslation $translation,
		string $message = '',
	) {
		parent::__construct($message, 0, $previous);
	}

	public static function create(Throwable $throwable): ChallengeCodeGenerationFailedException
	{
		return new self(
			$throwable,
			new ExceptionTranslation(
				'user.authentication',
				'challenge_code_generation_failed',
			),
			'Unable to generate authentication challenge code.',
		);
	}
}
