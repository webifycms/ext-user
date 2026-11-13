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

namespace Webify\User\Context\Authentication\Domain\Service;

use Webify\User\Domain\ValueObject\UserId;

/**
 * How a challenge secret reaches the person it was meant for.
 *
 * The code that sends it lives elsewhere, so the same sign-in flow can work over email, over
 * text message, or through any other channel the site wants to offer.
 */
interface ChallengeSecretDeliveryInterface
{
	/**
	 * Sends the secret to the person.
	 *
	 * @param UserId $userId          the user identifier
	 * @param string $challengeType   the authentication challenge type
	 * @param string $challengeSecret the authentication challenge secret
	 */
	public function deliver(UserId $userId, string $challengeType, string $challengeSecret): void;
}
