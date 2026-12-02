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

/**
 * The secret a person has to present to finish a challenge.
 *
 * A challenge may use a short code, a long token, or something else in future, so everything
 * that checks a secret works against this one shape.
 */
interface ChallengeSecretInterface
{
	/**
	 * Checks the secret that was given against the one that was issued.
	 */
	public function verify(self $secret): bool;
}
