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

namespace Webify\User\Context\Identity\Domain\Exception;

use InvalidArgumentException;
use Webify\Base\Contract\Exception\TranslatableExceptionInterface;
use Webify\Base\Contract\Translation\ExceptionTranslation;

/**
 * Thrown when a display name is empty, or is shorter or longer than it is allowed
 * to be.
 */
final class InvalidDisplayNameException extends InvalidArgumentException implements TranslatableExceptionInterface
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

	public static function create(int $minLength, int $maxLength): self
	{
		return new self(
			new ExceptionTranslation(
				'user.identity',
				'invalid_display_name',
				[
					'min_length' => $minLength,
					'max_length' => $maxLength,
				]
			),
			sprintf('Invalid display name, allowed minimum and maximum length are: "%d-%d"', $minLength, $maxLength)
		);
	}
}
