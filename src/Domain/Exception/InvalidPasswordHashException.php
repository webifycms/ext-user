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

namespace Webify\User\Domain\Exception;

use InvalidArgumentException;
use Webify\Base\Contract\Exception\TranslatableExceptionInterface;
use Webify\Base\Contract\Translation\ExceptionTranslation;

/**
 * Thrown when the text given for a password hash is not a valid one.
 *
 * It lives here, rather than in one part of the user code, because the password hash is used
 * by every part.
 */
final class InvalidPasswordHashException extends InvalidArgumentException implements TranslatableExceptionInterface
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

	/**
	 * @param string $hash the invalid password hash value
	 */
	public static function forInvalidPasswordHash(string $hash): self
	{
		return new self(
			new ExceptionTranslation(
				'user.identity',
				'invalid_password_hash',
				['hash' => $hash]
			),
			sprintf('Invalid password hash: "%s"', $hash)
		);
	}
}
