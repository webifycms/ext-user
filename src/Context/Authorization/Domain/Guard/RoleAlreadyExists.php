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

namespace Webify\User\Context\Authorization\Domain\Guard;

use Webify\User\Context\Authorization\Domain\Exception\RoleAlreadyExistsException;
use Webify\User\Context\Authorization\Domain\Repository\RoleRepositoryInterface;
use Webify\User\Context\Authorization\Domain\ValueObject\RoleSlug;

/**
 * Stops a role being created with a slug that is already taken.
 */
final readonly class RoleAlreadyExists
{
	public function __construct(
		private RoleRepositoryInterface $repository
	) {}

	/**
	 * Checks that no role already uses this slug.
	 *
	 * Without this check a second role could be created under the same short name, and
	 * there would be no way to tell which one was meant.
	 *
	 * @param RoleSlug $slug the slug of the role being checked
	 *
	 * @throws RoleAlreadyExistsException if a role with the given slug already exists
	 */
	public function guard(RoleSlug $slug): void
	{
		if ($this->repository->isExist($slug)) {
			throw RoleAlreadyExistsException::forSlug((string) $slug);
		}
	}
}
