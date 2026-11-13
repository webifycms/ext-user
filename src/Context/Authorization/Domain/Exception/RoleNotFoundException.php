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

use RuntimeException;
use Webify\Base\Contract\Exception\TranslatableExceptionInterface;
use Webify\Base\Contract\Translation\ExceptionTranslation;

/**
 * Thrown when no role matches the id or slug that was given.
 */
final class RoleNotFoundException extends RuntimeException implements TranslatableExceptionInterface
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

	public static function forId(string $id): RoleNotFoundException
	{
		return new self(
			new ExceptionTranslation(
				'user.authorization',
				'role_not_found',
				['id'=> $id]
			),
			sprintf('Role not found for id: "%s"', $id)
		);
	}

	public static function forSlug(string $slug): RoleNotFoundException
	{
		return new self(
			new ExceptionTranslation(
				'user.authorization',
				'role_not_found',
				['slug'=> $slug]
			),
			sprintf('Role not found for slug: "%s"', $slug)
		);
	}
}
