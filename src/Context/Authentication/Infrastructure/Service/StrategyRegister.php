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

namespace Webify\User\Context\Authentication\Infrastructure\Service;

use Webify\Base\Domain\Contract\Authentication\Service\StrategyRegisterInterface;
use Webify\Base\Domain\Contract\Authentication\StrategyInterface;
use Webify\User\Context\Authentication\Infrastructure\Exception\StrategyNotFoundException;

use function array_key_exists;

/**
 * Keeps the list of ways a person can sign in, such as by password or by one-time code.
 *
 * Each one is looked up by a short name, so the rest of the code can ask for "password"
 * without knowing which class does the work.
 */
final class StrategyRegister implements StrategyRegisterInterface
{
	/**
	 * The sign-in methods that are available, keyed by the name each is looked up with.
	 *
	 * @var array <string, StrategyInterface>
	 */
	private array $store = [];

	/**
	 * {@inheritDoc}
	 */
	public function register(StrategyInterface $strategy): void
	{
		$this->store[$strategy->getIdentifier()] = $strategy;
	}

	/**
	 * {@inheritDoc}
	 */
	public function get(string $identifier): StrategyInterface
	{
		if (!$this->has($identifier)) {
			throw StrategyNotFoundException::forIdentifier($identifier);
		}

		return $this->store[$identifier];
	}

	/**
	 * {@inheritDoc}
	 */
	public function getAll(): array
	{
		return $this->store;
	}

	/**
	 * Reports whether a sign-in method with this name is registered.
	 */
	private function has(string $identifier): bool
	{
		return array_key_exists($identifier, $this->store);
	}
}
