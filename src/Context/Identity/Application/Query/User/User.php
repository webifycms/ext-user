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

namespace Webify\User\Context\Identity\Application\Query\User;

/**
 * A plain summary of a user account, made for reading rather than for changing.
 *
 * It holds only what a list or a profile page needs, and it cannot be altered once it has
 * been made.
 */
final readonly class User
{
	/**
	 * @param string $id          unique identifier for the object
	 * @param string $email       email address associated with the object
	 * @param string $displayName display name for the object
	 * @param string $status      current status of the object
	 * @param string $createdAt   creation timestamp of the object
	 * @param string $updatedAt   last updated timestamp of the object
	 */
	public function __construct(
		public string $id,
		public string $email,
		public string $displayName,
		public string $status,
		public string $createdAt,
		public string $updatedAt
	) {}
}
