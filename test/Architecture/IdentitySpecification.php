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

namespace Webify\User\Test\Architecture;

use Exception;
use PHPat\Selector\Selector;
use PHPat\Test\Builder\Rule;
use PHPat\Test\PHPat;

/**
 * Keeps the Identity parts in their place.
 *
 * The rules below stop each layer from reaching past the layer it is allowed to reach, so the
 * design stays easy to change without the whole thing falling apart.
 *
 * @internal
 */
final class IdentitySpecification
{
	/**
	 * Nothing in the identity domain may reach into application or infrastructure code.
	 *
	 * A use case that pulls together several things belongs in the application layer; if the
	 * domain knew how to pull them together, its rules would depend on how to do the work
	 * rather than on the rules themselves.
	 */
	public function testDomainDoesNotDependOnApplicationOrInfrastructure(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Identity\Domain'))
			->shouldNot()
			->dependOn()
			->classes(
				Selector::inNamespace('Webify\User\Context\Identity\Application'),
				Selector::inNamespace('Webify\User\Context\Identity\Infrastructure'),
			)
			->because('Domain is the innermost layer and must not depend on outer layers')
		;
	}

	/**
	 * Nothing in the identity application layer may reach into infrastructure code.
	 *
	 * The use cases describe what must happen, not which database or delivery method does it.
	 */
	public function testApplicationDoesNotDependOnInfrastructure(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Identity\Application'))
			->shouldNot()
			->dependOn()
			->classes(Selector::inNamespace('Webify\User\Context\Identity\Infrastructure'))
			->because('Application should not depend on Infrastructure details')
		;
	}

	/**
	 * Every identity error from the domain must be a standard exception, so callers can
	 * catch it in the usual way.
	 */
	public function testDomainExceptionsExtendException(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Identity\Domain\Exception'))
			->should()
			->extend()
			->classes(Selector::classname(Exception::class))
			->because('All domain exceptions must extend \Exception to ensure consistent error handling')
		;
	}

	/**
	 * Every identity error from the infrastructure must be a standard exception, so callers
	 * can catch it in the usual way.
	 */
	public function testInfrastructureExceptionsExtendException(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Identity\Infrastructure\Exception'))
			->should()
			->extend()
			->classes(Selector::classname(Exception::class))
			->because('All infrastructure exceptions must extend \Exception')
		;
	}
}
