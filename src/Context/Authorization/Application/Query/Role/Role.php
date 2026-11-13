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

namespace Webify\User\Context\Authorization\Application\Query\Role;

/**
 * A plain summary of a role, made for reading rather than for changing.
 *
 * It holds only what a list of roles needs, and it cannot be altered once it has been made.
 *
 * @todo Permissions type should be decided later after the persistence layer is implemented.
 */
final readonly class Role
{
	/**
	 * @param array<array{
	 *      scope: string,
	 *      action: string,
	 *      resource: string,
	 *  }> $permissions
	 */
	public function __construct(
		public string $id,
		public string $name,
		public string $slug,
		public array $permissions,
		public bool $isSystemRole
	) {}
}
