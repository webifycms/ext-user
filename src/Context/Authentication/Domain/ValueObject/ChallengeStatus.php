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
 * How far a challenge has got: either it is still waiting to be checked, or it has been
 * used.
 */
enum ChallengeStatus: string
{
	case Pending   = 'pending';
	case Completed = 'completed';

	public function isPending(): bool
	{
		return self::Pending === $this;
	}

	public function isCompleted(): bool
	{
		return self::Completed === $this;
	}
}
