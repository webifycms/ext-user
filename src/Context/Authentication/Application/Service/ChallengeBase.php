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

namespace Webify\User\Context\Authentication\Application\Service;

use Webify\Base\Domain\Contract\Authentication\{
	AuthenticatedUser,
	CredentialsInterface,
	StrategyInterface,
	UserCredentials,
	UserCredentialsLookupInterface,
};
use Webify\Base\Domain\Contract\Authentication\Service\{ChallengeBasedInterface, StrategyRegisterInterface};
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Authentication\Domain\Entity\Session;
use Webify\User\Context\Authentication\Domain\Exception\{
	AuthenticationFailedException,
	ChallengeNotFoundException,
	InvalidChallengeSecretException,
};
use Webify\User\Context\Authentication\Domain\Guard\UserMustBeActive;
use Webify\User\Context\Authentication\Domain\ValueObject\{
	AuthenticatedUser as AuthenticatedUserValueObject,
	ChallengeCode,
	ChallengeSecretInterface,
	ChallengeToken,
	ChallengeType,
};
use Webify\User\Domain\ValueObject\{UserId, UserStatus};

/**
 * Signs a person in by asking for a second proof, such as a code sent to their email.
 *
 * The sign-in happens in two halves. The first half looks the person up and starts the
 * challenge; the second half checks the secret they send back and opens a session.
 */
final readonly class ChallengeBase implements ChallengeBasedInterface
{
	/**
	 * How long a session opened this way lasts.
	 */
	private const int SESSION_TTL_MINUTES = 60;

	public function __construct(
		private UserCredentialsLookupInterface $userLookup,
		private StrategyRegisterInterface $strategyRegister,
		private UserMustBeActive $userMustBeActive,
		private VerifyChallenge $verifyChallenge,
		private OpenSession $openSession
	) {}

	/**
	 * {@inheritDoc}
	 *
	 * 1. The person is looked up by the email they gave.
	 * 2. Their account is checked, so an account that is closed or not yet active cannot
	 *    start a sign-in.
	 * 3. The method that matches the credentials is found and asked to start the challenge.
	 *
	 * @throws AuthenticationFailedException if the authentication initiation fails
	 */
	public function initiate(CredentialsInterface $credentials): void
	{
		$user = $this->userLookup($credentials);

		$this->userMustBeActive->guard(UserStatus::fromString($user->status));

		$strategy = $this->strategyLookup($credentials);

		$strategy->initiate($credentials, $user);
	}

	/**
	 * {@inheritDoc}
	 *
	 * 1. The secret the person sent back has to be there; without it there is nothing to
	 *    check.
	 * 2. The person is looked up and their account is checked.
	 * 3. The secret is checked against the challenge that is waiting for them.
	 * 4. A session is opened and the signed-in person is returned.
	 *
	 * A secret that does not match is reported as a plain sign-in failure, so a person cannot
	 * tell a missing challenge from a wrong code.
	 *
	 * @throws AuthenticationFailedException if the authentication fails
	 */
	public function complete(CredentialsInterface $credentials): AuthenticatedUser
	{
		if (!$credentials->has('secret')) {
			throw AuthenticationFailedException::forMissingSecret();
		}

		$user = $this->userLookup($credentials);

		$this->userMustBeActive->guard(UserStatus::fromString($user->status));

		$userId        = UserId::fromString($user->id);
		$secret        = $this->identifySecretType($credentials);

		try {
			$this->verifyChallenge->verify($userId, $secret);
		} catch (ChallengeNotFoundException|InvalidChallengeSecretException) { // @phpstan-ignore catch.neverThrown
			throw AuthenticationFailedException::forInvalid();
		}

		$session = $this->openSession(UserId::fromString($user->id));

		return new AuthenticatedUser(
			$userId->toNative(),
			$user->email,
			$user->displayName,
			DateTime::now()->toNative(),
			$session->getAccessToken()->toNative(),
			$session->getRefreshToken()->toNative()
		);
	}

	/**
	 * Finds the method that matches the credentials, and checks that it supports what was
	 * given.
	 */
	private function strategyLookup(CredentialsInterface $credentials): StrategyInterface
	{
		$strategy = $this->strategyRegister->get($credentials->getStrategyIdentifier());

		if (!$strategy->isSupported($credentials)) {
			throw AuthenticationFailedException::strategyNotSupported($credentials->getStrategyIdentifier());
		}

		return $strategy;
	}

	/**
	 * Works out whether the secret that came back is a code or a token, so that it can be
	 * checked in the right form.
	 */
	private function identifySecretType(CredentialsInterface $credentials): ChallengeSecretInterface
	{
		$strategy = $this->strategyLookup($credentials);
		$type     = ChallengeType::tryFrom(str_replace('challenge_', '', $strategy->getIdentifier()));

		if (null === $type) {
			throw AuthenticationFailedException::forInvalid();
		}

		$secret = $this->requiredString($credentials, 'secret');

		if ($type->isCode()) {
			return ChallengeCode::fromString($secret);
		}

		return ChallengeToken::fromString($secret);
	}

	/**
	 * Finds the person by the email they gave.
	 */
	private function userLookup(CredentialsInterface $credentials): UserCredentials
	{
		if (!$credentials->has('email')) {
			throw AuthenticationFailedException::forMissingEmail();
		}

		$email = $this->requiredString($credentials, 'email');
		$user  = $this->userLookup->findByEmail($email);

		if (null === $user) {
			throw AuthenticationFailedException::userNotFound($email);
		}

		return $user;
	}

	/**
	 * Reads a value that has to be there and has to be text.
	 *
	 * The credentials are read one key at a time, and a value can be of any type, so a key
	 * that is present may still hold something that is not text. Checking here keeps the rest
	 * of the flow safe, and turns a malformed request into a sign-in failure instead of a
	 * crash.
	 *
	 * @throws AuthenticationFailedException if the value is missing or not a string
	 */
	private function requiredString(CredentialsInterface $credentials, string $key): string
	{
		$value = $credentials->get($key);

		if (!is_string($value)) {
			throw AuthenticationFailedException::forInvalid();
		}

		return $value;
	}

	/**
	 * Opens a session that lasts for the number of minutes set above.
	 */
	private function openSession(UserId $userId): Session
	{
		$datetime = DateTime::fromString(
			sprintf('+%d minutes', self::SESSION_TTL_MINUTES),
			'UTC'
		);

		return $this->openSession->open(
			AuthenticatedUserValueObject::fromSuccessfulAuthentication($userId),
			$datetime->toNative()
		);
	}
}
