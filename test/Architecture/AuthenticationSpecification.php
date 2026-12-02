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
 * Keeps the Authentication parts in their place.
 *
 * The rules below stop each layer from reaching past the layer it is allowed to reach, so the
 * design stays easy to change without the whole thing falling apart.
 *
 * @internal
 */
final class AuthenticationSpecification
{
	/**
	 * Nothing in the authentication domain may reach into application or infrastructure code.
	 *
	 * The ways of signing in are worked out as use cases in the application layer for a reason;
	 * if the domain knew about them, the rules about who can sign in would depend on how they
	 * sign in rather than the other way round.
	 */
	public function testDomainDoesNotDependOnApplicationOrInfrastructure(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Authentication\Domain'))
			->shouldNot()
			->dependOn()
			->classes(
				Selector::inNamespace('Webify\User\Context\Authentication\Application'),
				Selector::inNamespace('Webify\User\Context\Authentication\Infrastructure'),
			)
			->because('Domain is the innermost layer and must not depend on outer layers')
		;
	}

	/**
	 * Nothing in the authentication application layer may reach into infrastructure code.
	 *
	 * The use cases describe what must happen, not which database or delivery method does it.
	 */
	public function testApplicationDoesNotDependOnInfrastructure(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Authentication\Application'))
			->shouldNot()
			->dependOn()
			->classes(Selector::inNamespace('Webify\User\Context\Authentication\Infrastructure'))
			->because('Application should not depend on Infrastructure details')
		;
	}

	/**
	 * Every authentication error from the domain must be a standard exception, so callers
	 * can catch it in the usual way.
	 */
	public function testDomainExceptionsExtendException(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Authentication\Domain\Exception'))
			->should()
			->extend()
			->classes(Selector::classname(Exception::class))
			->because('All domain exceptions must extend \Exception to ensure consistent error handling')
		;
	}

	/**
	 * Every authentication error from the infrastructure must be a standard exception, so
	 * callers can catch it in the usual way.
	 */
	public function testInfrastructureExceptionsExtendException(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Authentication\Infrastructure\Exception'))
			->should()
			->extend()
			->classes(Selector::classname(Exception::class))
			->because('All infrastructure exceptions must extend \Exception')
		;
	}
}
