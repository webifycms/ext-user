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
 * Keeps the Authorization parts in their place.
 *
 * The rules below stop each layer from reaching past the layer it is allowed to reach, so the
 * design stays easy to change without the whole thing falling apart.
 *
 * @internal
 */
final class AuthorizationSpecification
{
	/**
	 * Nothing in the authorization domain may reach into application or infrastructure code.
	 */
	public function testDomainDoesNotDependOnApplicationOrInfrastructure(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Authorization\Domain'))
			->shouldNot()
			->dependOn()
			->classes(
				Selector::inNamespace('Webify\User\Context\Authorization\Application'),
				Selector::inNamespace('Webify\User\Context\Authorization\Infrastructure'),
			)
			->because('Domain is the innermost layer and must not depend on outer layers')
		;
	}

	/**
	 * Nothing in the authorization application layer may reach into infrastructure code.
	 *
	 * The use cases describe what must happen, not which database or delivery method does it.
	 */
	public function testApplicationDoesNotDependOnInfrastructure(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Authorization\Application'))
			->shouldNot()
			->dependOn()
			->classes(Selector::inNamespace('Webify\User\Context\Authorization\Infrastructure'))
			->because('Application should not depend on Infrastructure details')
		;
	}

	/**
	 * Every authorization error from the domain must be a standard exception, so callers
	 * can catch it in the usual way.
	 */
	public function testDomainExceptionsExtendException(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Authorization\Domain\Exception'))
			->should()
			->extend()
			->classes(Selector::classname(Exception::class))
			->because('All domain exceptions must extend \Exception to ensure consistent error handling')
		;
	}

	/**
	 * Every authorization error from the infrastructure must be a standard exception, so
	 * callers can catch it in the usual way.
	 *
	 * This rule does nothing for now because there are no infrastructure classes in the
	 * authorization part yet; it will start working the moment any are added.
	 */
	public function testInfrastructureExceptionsExtendException(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Context\Authorization\Infrastructure\Exception'))
			->should()
			->extend()
			->classes(Selector::classname(Exception::class))
			->because('All infrastructure exceptions must extend \Exception')
		;
	}
}
