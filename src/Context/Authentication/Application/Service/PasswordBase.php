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

use DateTimeImmutable;
use DateTimeZone;
use Webify\Base\Domain\Contract\Authentication\{
	AuthenticatedUser,
	CredentialsInterface,
	UserCredentials,
	UserCredentialsLookupInterface,
};
use Webify\Base\Domain\Contract\Authentication\Service\PasswordBaseInterface;
use Webify\Base\Domain\Contract\Identity\Service\PasswordHasherInterface;
use Webify\Base\Domain\ValueObject\DateTime;
use Webify\User\Context\Authentication\Domain\Entity\Session;
use Webify\User\Context\Authentication\Domain\Exception\AuthenticationFailedException;
use Webify\User\Context\Authentication\Domain\Guard\UserMustBeActive;
use Webify\User\Context\Authentication\Domain\Service\ChallengeSecretDeliveryInterface;
use Webify\User\Context\Authentication\Domain\ValueObject\{
	AuthenticatedUser as AuthenticatedUserValueObject,
	ChallengeCode,
	ChallengeType,
};
use Webify\User\Domain\ValueObject\{UserId, UserStatus};

/**
 * Signs a person in with an email address and a password.
 *
 * When the account has a second step switched on, the password is checked but no session is
 * opened. A code is sent out instead, and the sign-in is finished by the challenge-based
 * service.
 */
final readonly class PasswordBase implements PasswordBaseInterface
{
	/**
	 * How long a session opened this way lasts.
	 */
	private const int SESSION_TTL_MINUTES = 60;

	public function __construct(
		private UserCredentialsLookupInterface $credentialLookup,
		private PasswordHasherInterface $passwordHasher,
		private UserMustBeActive $userMustBeActive,
		private IssueChallenge $issueChallenge,
		private OpenSession $openSession,
		private ChallengeSecretDeliveryInterface $delivery
	) {}

	/**
	 * {@inheritDoc}
	 *
	 * 1. The email and the password both have to be there.
	 * 2. The person is looked up by the email they gave.
	 * 3. Their account is checked, so a closed or not yet active account cannot sign in.
	 * 4. The password is checked against the stored one.
	 * 5. If the account has a second step switched on, a code is sent and the sign-in stops
	 *    here, without a session.
	 * 6. Otherwise a session is opened and the signed-in person is returned.
	 *
	 * @throws AuthenticationFailedException if the authentication fails
	 */
	public function authenticate(CredentialsInterface $request): ?AuthenticatedUser
	{
		if (!$request->has('email')) {
			throw AuthenticationFailedException::forMissingEmail();
		}

		if (!$request->has('password')) {
			throw AuthenticationFailedException::forMissingPassword();
		}

		$email    = $this->requiredString($request, 'email');
		$password = $this->requiredString($request, 'password');

		$userCredentials = $this->userLookup($email);

		$this->userMustBeActive->guard(UserStatus::fromString($userCredentials->status));

		if (!$this->passwordHasher->verify($password, $userCredentials->passwordHash)) {
			throw AuthenticationFailedException::forInvalid();
		}

		$userId = UserId::fromString($userCredentials->id);

		if ($userCredentials->isTwoFactorEnabled) {
			$this->issueCode($userId);

			// Interrupt the authentication process to wait for the user to enter the code
			return null;
		}

		// Open a session for the user
		$session = $this->openSession($userId);

		return new AuthenticatedUser(
			$userId->toNative(),
			$userCredentials->email,
			$userCredentials->displayName,
			DateTime::now()->toNative(),
			$session->getAccessToken()->toNative(),
			$session->getRefreshToken()->toNative()
		);
	}

	/**
	 * Finds the person by the email they gave.
	 *
	 * @throws AuthenticationFailedException if the user is not found
	 */
	private function userLookup(string $email): UserCredentials
	{
		$userCredentials = $this->credentialLookup->findByEmail($email);

		if (null === $userCredentials) {
			throw AuthenticationFailedException::userNotFound($email);
		}

		return $userCredentials;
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
	 * Sends the person a code to type in, because their account has a second step switched
	 * on.
	 */
	private function issueCode(UserId $userId): void
	{
		$challenge = $this->issueChallenge->issue($userId, ChallengeType::Code);

		/** @var ChallengeCode $challengeCode */
		$challengeCode = $challenge->getSecret();

		$this->delivery->deliver($userId, $challenge->getType()->value, $challengeCode->toNative());
	}

	/**
	 * Opens a session that lasts for the number of minutes set above.
	 */
	private function openSession(UserId $userId): Session
	{
		return $this->openSession->open(
			AuthenticatedUserValueObject::fromSuccessfulAuthentication($userId),
			new DateTimeImmutable(
				sprintf('+%d minutes', self::SESSION_TTL_MINUTES),
				new DateTimeZone('UTC')
			)
		);
	}
}
