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

use Webify\User\Context\Authorization\Domain\Exception\InvalidRoleSlugException;

/**
 * The short name of a role, written as `vendor.slug`.
 *
 * A slug is the lowercase name a thing is known by in web addresses, for example
 * `acme.site-editor`. The part before the dot is the vendor — the organisation or extension
 * that owns the role — so two vendors can use the same role name without running into each
 * other.
 */
final readonly class RoleSlug
{
	/**
	 * The shape each part of the slug has to be in: lowercase letters, numbers and single
	 * hyphens, with no hyphen at the start or the end and no two hyphens in a row.
	 */
	private const string PATTERN_FORMAT = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

	/**
	 * A slug is made of two parts, and both of them have to be in the allowed shape.
	 */
	final public function __construct(
		private string $vendor,
		private string $slug
	) {
		if (!$this->isValid()) {
			throw InvalidRoleSlugException::forInvalidSlug($this->slug);
		}
	}

	public function __toString(): string
	{
		return $this->vendor . '.' . $this->slug;
	}

	/**
	 * Splits a `vendor.slug` string into its two parts.
	 *
	 * @throws InvalidRoleSlugException if the slug did not have the dot separator
	 */
	public static function fromString(string $value): self
	{
		if (false === str_contains($value, '.')) {
			throw InvalidRoleSlugException::forInvalidSeparator($value);
		}

		[$vendor, $slug] = explode('.', $value);

		return new self($vendor, $slug);
	}

	public function getVendor(): string
	{
		return $this->vendor;
	}

	public function getSlug(): string
	{
		return $this->slug;
	}

	/**
	 * @return array{vendor: string, slug: string}
	 */
	public function toNative(): array
	{
		return [
			'vendor' => $this->vendor,
			'slug'   => $this->slug,
		];
	}

	public function equals(self $other): bool
	{
		return $this->toNative() === $other->toNative();
	}

	/**
	 * Checks that both parts of the slug are in the allowed shape.
	 */
	private function isValid(): bool
	{
		if (false === (bool) preg_match(self::PATTERN_FORMAT, $this->vendor)) {
			return false;
		}

		return (bool) preg_match(self::PATTERN_FORMAT, $this->slug);
	}
}
