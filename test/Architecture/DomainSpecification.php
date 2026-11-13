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
 * Keeps the shared parts in their place.
 *
 * The shared parts are used by every part of the user code, so they cannot know about any
 * of them in return. If they did, none of the parts could be changed on their own.
 *
 * @internal
 */
final class DomainSpecification
{
	/**
	 * The shared parts must not reach into any of the individual parts.
	 */
	public function testSharedKernelDoesNotDependOnContext(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Domain'))
			->shouldNot()
			->dependOn()
			->classes(Selector::inNamespace('Webify\User\Context'))
			->because('the shared kernel sits below every context and must not depend on one')
		;
	}

	/**
	 * The shared parts must not reach into the top-level application layer.
	 */
	public function testSharedKernelDoesNotDependOnApplication(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Domain'))
			->shouldNot()
			->dependOn()
			->classes(Selector::inNamespace('Webify\User\Application'))
			->because('the shared kernel must not depend on an outer layer')
		;
	}

	/**
	 * The shared parts must not reach into the infrastructure layer.
	 */
	public function testSharedKernelDoesNotDependOnInfrastructure(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Domain'))
			->shouldNot()
			->dependOn()
			->classes(Selector::inNamespace('Webify\User\Infrastructure'))
			->because('the shared kernel must not depend on an outer layer')
		;
	}

	/**
	 * Every shared exception must be a standard exception, so callers can catch it in the
	 * usual way.
	 */
	public function testSharedKernelExceptionsExtendException(): Rule
	{
		return PHPat::rule()
			->classes(Selector::inNamespace('Webify\User\Domain\Exception'))
			->should()
			->extend()
			->classes(Selector::classname(Exception::class))
			->because('All domain exceptions must extend \Exception to ensure consistent error handling')
		;
	}
}
