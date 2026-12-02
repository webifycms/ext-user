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

namespace Webify\User\Context\Identity\Infrastructure\Service;

use ValueError;
use Webify\Base\Domain\Contract\Identity\Service\PasswordHasherInterface;
use Webify\User\Context\Identity\Infrastructure\Exception\FailedToHashPasswordException;

use function password_hash;
use function password_verify;

/**
 * Turns a plain password into a hash, and checks a typed password against a hash that was
 * stored earlier.
 */
final readonly class PasswordHasher implements PasswordHasherInterface
{
	/**
	 * {@inheritDoc}
	 */
	public function hash(string $password): string
	{
		try {
			return password_hash($password, PASSWORD_DEFAULT);
		} catch (ValueError $throwable) {
			throw FailedToHashPasswordException::create($throwable);
		}
	}

	/**
	 * {@inheritDoc}
	 */
	public function verify(string $password, string $hash): bool
	{
		return password_verify($password, $hash);
	}
}
