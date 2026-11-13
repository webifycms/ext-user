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

use JsonSerializable;
use Webify\User\Context\Authorization\Domain\Exception\PermissionValidationException;

/**
 * One thing that is allowed, such as "edit articles" or "read the list of users".
 *
 * A permission is written as three parts: the area it belongs to, the action, and the thing
 * being acted on. For example `post` / `edit` / `article`.
 *
 * Any part may be a star, which means "any". A role holding `*` / `*` / `*` therefore allows
 * everything, and one holding `post` / `*` / `*` allows anything at all to do with posts. The
 * star is worked out here rather than by each caller, so every part of the site reads it the
 * same way.
 */
final readonly class Permission implements JsonSerializable
{
	/**
	 * Only the factory methods below build this, so a permission always arrives with all
	 * three parts filled in.
	 *
	 * @param string $scope    the scope of the permission, e.g., "post", "user"
	 * @param string $action   the action to be performed
	 * @param string $resource the resource associated with the action
	 *
	 * @throws PermissionValidationException if the one of the property is empty
	 */
	private function __construct(
		private string $scope,
		private string $action,
		private string $resource,
	) {
		if (!$this->isValid()) {
			throw PermissionValidationException::forInvalidProperties();
		}
	}

	public function __toString(): string
	{
		return 'scope: ' . $this->scope
			. ', action: ' . $this->action
			. ', resource: ' . $this->resource;
	}

	/**
	 * Reports whether this permission covers the given area, action and thing.
	 *
	 * A star in any part of the permission covers every value for that part.
	 */
	public function matches(string $scope, string $action, string $resource): bool
	{
		$match = '*' === $this->scope || $this->scope === $scope;
		$match = $match && ('*' === $this->action || $this->action === $action);

		return $match && ('*' === $this->resource || $this->resource === $resource);
	}

	/**
	 * @return array{
	 *     scope: string,
	 *     action: string,
	 *     resource: string,
	 * } an associative array containing the action and resource
	 */
	public function toNative(): array
	{
		return [
			'scope'    => $this->scope,
			'action'   => $this->action,
			'resource' => $this->resource,
		];
	}

	/**
	 * @return array{
	 *      scope: string,
	 *      action: string,
	 *      resource: string,
	 *  } an associative array containing the action and resource
	 */
	public function jsonSerialize(): array
	{
		return $this->toNative();
	}

	public function equals(self $other): bool
	{
		return $this->toNative() === $other->toNative();
	}

	/**
	 * @param array{
	 *     scope: string,
	 *     action: string,
	 *     resource: string,
	 * } $permission an associative array containing 'action' and 'resource' keys
	 *
	 * @return self a new instance of the class initialized with the provided data
	 */
	public static function fromNative(array $permission): self
	{
		return new self($permission['scope'], $permission['action'], $permission['resource']);
	}

	/**
	 * Creates a permission that covers everything.
	 *
	 * @return self a new instance with wildcard configuration
	 */
	public static function wildcard(): self
	{
		return new self('*', '*', '*');
	}

	/**
	 * Creates a permission that covers anything at all within one area.
	 *
	 * @param string $scope the scope for which to create the wildcard permission
	 *
	 * @return self a new instance with wildcard configuration for the specified scope
	 */
	public static function scopedWildcard(string $scope): self
	{
		return new self($scope, '*', '*');
	}

	/**
	 * Checks that all three parts of the permission are filled in.
	 *
	 * @return bool true if both action and resource are non-empty, false otherwise
	 */
	private function isValid(): bool
	{
		if ('' === trim($this->scope) || '' === trim($this->action) || '' === trim($this->resource)) {
			return false;
		}

		return true;
	}
}
