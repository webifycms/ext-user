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

namespace Webify\User\Context\Authorization\Domain\Exception;

use DomainException;
use Webify\Base\Contract\Exception\TranslatableExceptionInterface;
use Webify\Base\Contract\Translation\ExceptionTranslation;

/**
 * Thrown when the same role is given to the same person a second time.
 */
final class DuplicateRoleAssignmentException extends DomainException implements TranslatableExceptionInterface
{
	/**
	 * Only the factory methods below build this, so the translation and the message always
	 * arrive in the agreed shape.
	 *
	 * @param ExceptionTranslation $translation the translation object for this exception
	 * @param string               $message     the exception message (optional)
	 */
	private function __construct(
		public readonly ExceptionTranslation $translation,
		string $message = ''
	) {
		parent::__construct($message);
	}

	public static function forRoleAndSubject(string $roleId, string $subjectId, ?string $tenantId = null): self
	{
		return new self(
			new ExceptionTranslation(
				'user.authorization',
				'role_assignment_exists',
				[
					'roleId'    => $roleId,
					'subjectId' => $subjectId,
					'tenantId'  => $tenantId,
				]
			),
			sprintf(
				'Role assignment is already exists for the given role "%s" and subject "%s".',
				$roleId,
				$subjectId
			)
		);
	}
}
