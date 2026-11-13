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

namespace Webify\User\Context\Identity\Domain\ValueObject;

use Webify\User\Context\Identity\Domain\Exception\InvalidDisplayNameException;

/**
 * The name a user is shown by, such as "Jane Doe".
 *
 * This is the name that appears in places where the email address would be awkward or too
 * long to read. It has to be between 3 and 255 characters long.
 */
final readonly class DisplayName
{
	/**
	 * The shortest and longest a display name may be.
	 */
	private const int MIN_LENGTH = 3;
	private const int MAX_LENGTH = 255;

	/**
	 * Only `fromString()` builds this, so every name is checked before it is accepted.
	 *
	 * @param string $value the display name value to be associated with the instance
	 *
	 * @throws InvalidDisplayNameException if the provided display name is invalid
	 */
	private function __construct(private string $value)
	{
		if (!$this->isValid()) {
			throw InvalidDisplayNameException::create(self::MIN_LENGTH, self::MAX_LENGTH);
		}
	}

	public function __toString(): string
	{
		return $this->value;
	}

	public static function fromString(string $value): self
	{
		return new self(trim($value));
	}

	public function toNative(): string
	{
		return $this->value;
	}

	public function equals(self $other): bool
	{
		return $this->toNative() === $other->toNative();
	}

	/**
	 * Decides whether the name may be used.
	 *
	 * @return bool true if valid, false otherwise
	 */
	private function isValid(): bool
	{
		return '' !== $this->value
			&& mb_strlen($this->value) >= self::MIN_LENGTH
			&& mb_strlen($this->value) <= self::MAX_LENGTH;
	}
}
