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

namespace Webify\User\Context\Authorization\Application\Query\RoleAssignment;

use DateTimeImmutable;

/**
 * A plain summary of a role assignment, made for reading rather than for changing.
 *
 * It holds only what a list of assignments needs, and it cannot be altered once it has been
 * made.
 */
final readonly class RoleAssignment
{
	public function __construct(
		public string $id,
		public string $roleId,
		public string $subjectId,
		public ?string $tenantId = null,
		public ?DateTimeImmutable $expiresAt = null
	) {}
}
