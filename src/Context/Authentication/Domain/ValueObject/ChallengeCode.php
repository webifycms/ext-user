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

namespace Webify\User\Context\Authentication\Domain\ValueObject;

use Random\RandomException;
use Webify\User\Context\Authentication\Domain\Exception\{
	ChallengeCodeGenerationFailedException,
	InvalidChallengeCodeException,
};

/**
 * A short code, six digits long, that a person types in to prove they are who they say they
 * are.
 */
final readonly class ChallengeCode implements ChallengeSecretInterface
{
	/**
	 * How many digits the code has.
	 */
	private const int LENGTH = 6;

	/**
	 * Only the factory methods below build this, so every code is checked before it is
	 * accepted.
	 */
	private function __construct(
		private string $value
	) {
		if (!$this->isValid()) {
			throw InvalidChallengeCodeException::forInvalidCode($this->value);
		}
	}

	public function __toString(): string
	{
		return $this->value;
	}

	public static function fromNative(string $value): self
	{
		return new self(str_pad($value, self::LENGTH, '0', STR_PAD_LEFT));
	}

	public static function fromString(string $value): self
	{
		return new self($value);
	}

	/**
	 * Makes a new random code.
	 */
	public static function generate(): self
	{
		try {
			$code = str_pad(
				(string) random_int(0, 999999),
				self::LENGTH,
				'0',
				STR_PAD_LEFT
			);
		} catch (RandomException $exception) {
			throw ChallengeCodeGenerationFailedException::create($exception);
		}

		return new self($code);
	}

	public function equals(self $other): bool
	{
		return $this->value === $other->value;
	}

	public function toNative(): string
	{
		return $this->value;
	}

	/**
	 * {@inheritDoc}
	 */
	public function verify(ChallengeSecretInterface $secret): bool
	{
		if (!$secret instanceof self) {
			return false;
		}

		return $this->equals($secret);
	}

	/**
	 * Decides whether the value is a code that may be used.
	 */
	private function isValid(): bool
	{
		if (strlen($this->value) !== self::LENGTH) {
			return false;
		}

		if (!ctype_digit($this->value)) {
			return false;
		}

		return true;
	}
}
