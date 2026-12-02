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
 * The kinds of second step a sign-in can use.
 *
 * A code is typed in by the person; a token arrives in a link they open.
 */
enum ChallengeType: string
{
	case Code  = 'code';
	case Token = 'token';

	public function isCode(): bool
	{
		return self::Code === $this;
	}

	public function isToken(): bool
	{
		return self::Token === $this;
	}
}
