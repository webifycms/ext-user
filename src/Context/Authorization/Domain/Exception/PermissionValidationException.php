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

namespace Webify\User\Context\Authorization\Domain\Exception;

use InvalidArgumentException;
use Webify\Base\Contract\Exception\TranslatableExceptionInterface;
use Webify\Base\Contract\Translation\ExceptionTranslation;

/**
 * Thrown when a permission is missing one of the parts it needs, such as the action it
 * allows or the resource it applies to.
 */
final class PermissionValidationException extends InvalidArgumentException implements TranslatableExceptionInterface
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

	public static function forInvalidProperties(): PermissionValidationException
	{
		return new self(
			new ExceptionTranslation(
				'user.authorization',
				'invalid_permission'
			),
			'Invalid permission properties.'
		);
	}
}
