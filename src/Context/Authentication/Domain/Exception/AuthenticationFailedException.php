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

use InvalidArgumentException;
use Webify\Base\Contract\Exception\TranslatableExceptionInterface;
use Webify\Base\Contract\Translation\ExceptionTranslation;

/**
 * Thrown when a sign-in attempt cannot go ahead, either because something was missing
 * or because the email and password did not match.
 */
final class AuthenticationFailedException extends InvalidArgumentException implements TranslatableExceptionInterface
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

	public static function forMissingEmail(): AuthenticationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'email_required_for_authentication',
			),
			'Email is required for authentication.'
		);
	}

	public static function forMissingPassword(): AuthenticationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'password_required_for_authentication',
			),
			'Password is required for authentication.'
		);
	}

	public static function forMissingSecret(): AuthenticationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'secret_required_for_authentication',
			),
			'Secret is required for passwordless authentication.'
		);
	}

	public static function forInvalid(): AuthenticationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'invalid_user_credentials',
			),
			'Invalid user credentials.'
		);
	}

	public static function userNotFound(string $email): AuthenticationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'user_not_found',
				['email' => $email]
			),
			sprintf('User with email "%s" not found.', $email)
		);
	}

	public static function userNotActive(): AuthenticationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'user_not_active'
			),
			'User is not active.'
		);
	}

	public static function strategyNotSupported(string $strategyIdentifier): AuthenticationFailedException
	{
		return new self(
			new ExceptionTranslation(
				'user.authentication',
				'strategy_not_supported',
				['strategy' => $strategyIdentifier]
			),
			sprintf('Authentication strategy "%s" is not supported.', $strategyIdentifier)
		);
	}
}
