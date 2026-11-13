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

namespace Webify\User\Domain\ValueObject;

/**
 * The state a user account is in.
 *
 * Every part of the extension needs to know this, so the type lives in the shared part that
 * all of them can reach. It brings together two lists that used to live apart:
 *
 * - Identity knew `Active`, `Inactive` and `Deactivated` — the stages a user account passes
 *   through from the day it is created to the day it is closed.
 * - Authentication knew `Active` and `Unverified` — only the two stages it needs in order to
 *   decide whether a login may proceed.
 *
 * All four are kept here so that neither part loses a stage it depends on.
 */
enum UserStatus: string
{
	case Active      = 'active';
	case Inactive    = 'inactive';
	case Deactivated = 'deactivated';
	case Unverified  = 'unverified';

	/**
	 * Turns a stored status into the matching status.
	 *
	 * A status arrives from the outside as plain text — the stored user details hold it as a
	 * string, and so does a column read from the database — so this is the step that turns it
	 * back into a real type.
	 *
	 * A value that is not recognised becomes {@see self::Unverified} instead of throwing. A
	 * status the system cannot read means the data is not understood, and treating it as
	 * unverified keeps a guard from letting in a user whose state is unknown. Throwing would
	 * turn one unexpected row into an error escaping whatever happened to read it.
	 *
	 * @param string $status the stored status, such as 'active'
	 */
	public static function fromString(string $status): self
	{
		return self::tryFrom($status) ?? self::Unverified;
	}

	public function isActive(): bool
	{
		return self::Active === $this;
	}

	public function isInactive(): bool
	{
		return self::Inactive === $this;
	}

	public function isDeactivated(): bool
	{
		return self::Deactivated === $this;
	}

	public function isUnverified(): bool
	{
		return self::Unverified === $this;
	}
}
