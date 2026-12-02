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

namespace Webify\User\Domain\ValueObject;

use Webify\User\Domain\Exception\InvalidPasswordHashException;

use function password_get_info;

/**
 * A password kept in its hashed form.
 *
 * The Identity part creates the hash and the Authentication part checks it against a
 * password typed by a person, so the type lives in the shared part that both can reach.
 *
 * The value inside is always a hash made by one of PHP's own password hashing algorithms.
 * That is what makes it safe to hand straight to `password_verify()` for checking. An empty
 * value, a plain password, a half-written row, or a value with stray spaces around it is
 * refused rather than accepted quietly, because each of those means the stored data is
 * wrong and letting it through would hide the problem.
 *
 * Whether a value is a real hash is decided by `password_get_info()`, so this accepts
 * exactly the algorithms PHP knows about. If a different hasher is ever adopted — a legacy
 * `scrypt`/`pbkdf2` column, or a remote hashing service — this check has to be widened
 * to match it.
 */
final readonly class PasswordHash
{
	/**
	 * Only `fromHash()` builds this, so every hash is checked before it is accepted.
	 *
	 * @param string $value the password hash value
	 *
	 * @throws InvalidPasswordHashException
	 */
	private function __construct(private string $value)
	{
		if (!$this->isValid()) {
			throw InvalidPasswordHashException::forInvalidPasswordHash($this->value);
		}
	}

	public function __toString(): string
	{
		return $this->value;
	}

	public function toNative(): string
	{
		return $this->value;
	}

	public static function fromHash(string $value): self
	{
		return new self($value);
	}

	public function equals(self $other): bool
	{
		return $this->toNative() === $other->toNative();
	}

	/**
	 * Decides whether the value really is a hash.
	 *
	 * A recognised algorithm is the signal that the value is a real hash: `algo` is null for
	 * anything PHP does not recognise, including plaintext and malformed input.
	 */
	private function isValid(): bool
	{
		if ('' === $this->value) {
			return false;
		}

		return null !== password_get_info($this->value)['algo'];
	}
}
