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

namespace Webify\User\Context\Authentication\Application\Query\Session;

/**
 * A plain summary of a session, made for reading rather than for changing.
 *
 * It holds only what a list of signed-in devices needs, and it cannot be altered once it has
 * been made.
 */
final readonly class Session
{
	public function __construct(
		public string $id,
		public string $userId,
		public string $accessToken,
		public string $refreshToken,
		public string $expiresAt,
		public string $createdAt,
		public bool $revoked
	) {}
}
