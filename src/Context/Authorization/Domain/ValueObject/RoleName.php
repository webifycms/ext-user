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

namespace Webify\User\Context\Authorization\Domain\ValueObject;

use Webify\User\Context\Authorization\Domain\Exception\InvalidRoleNameException;

/**
 * The name of a role, such as "Site Editor".
 *
 * This is the name a person sees in a list of roles. It is not the short form used in web
 * addresses — that is the slug.
 */
final readonly class RoleName
{
	/**
	 * Only `fromString()` builds this, so every name is checked before it is accepted.
	 *
	 * @param string $name the name to be associated with the instance
	 *
	 * @throws InvalidRoleNameException if the provided name is invalid
	 */
	private function __construct(private string $name)
	{
		if (!$this->isValid()) {
			throw InvalidRoleNameException::forInvalidName($this->name);
		}
	}

	public function __toString(): string
	{
		return $this->name;
	}

	public static function fromString(string $name): self
	{
		return new self($name);
	}

	public function toNative(): string
	{
		return $this->name;
	}

	public function equals(self $other): bool
	{
		return $this->toNative() === $other->toNative();
	}

	/**
	 * Reports whether the name may be used.
	 *
	 * @return bool true if valid, false otherwise
	 */
	private function isValid(): bool
	{
		if ('' === $this->name) {
			return false;
		}

		return true;
	}
}
