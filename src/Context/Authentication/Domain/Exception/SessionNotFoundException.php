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
 * Thrown when no session matches the id or token that was given.
 */
final class SessionNotFoundException extends RuntimeException implements TranslatableExceptionInterface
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

	public static function forId(string $id): SessionNotFoundException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'session_not_found_for_id',
				['id' => $id]
			),
			sprintf('Session not found for id: "%s"', $id)
		);
	}

	public static function forAccessToken(string $token): SessionNotFoundException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'session_not_found_for_access_token',
				['token' => $token]
			),
			sprintf('Session not found for access token: "%s"', $token)
		);
	}

	public static function forRefreshToken(string $token): SessionNotFoundException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'session_not_found_for_refresh_token',
				['token' => $token]
			),
			sprintf('Session not found for refresh token: "%s"', $token)
		);
	}
}
