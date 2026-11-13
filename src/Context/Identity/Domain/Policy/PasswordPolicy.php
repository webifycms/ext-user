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

namespace Webify\User\Context\Identity\Domain\Policy;

/**
 * The rules a password has to meet before it is accepted.
 *
 * The rules cover how long the password may be and how many uppercase letters, lowercase
 * letters, digits and symbols it has to contain. Each rule can be set when the policy is
 * created, so how strong a password has to be can be decided without changing the code that
 * checks it.
 */
final readonly class PasswordPolicy
{
	/**
	 * The rules to apply. The numbers given here decide how strong a password has to be.
	 *
	 * @param int $minimumLength         minimal length of the password
	 * @param int $maximumLength         maximum length of the password
	 * @param int $minimumUppercaseChars minimum number of uppercase characters in the password
	 * @param int $minimumLowercaseChars minimum number of lowercase characters in the password
	 * @param int $minimumDigits         minimum number of digits in the password
	 * @param int $minimumSpecialChars   minimum number of special characters in the password
	 */
	public function __construct(
		private int $minimumLength = 12,
		private int $maximumLength = 128,
		private int $minimumUppercaseChars = 2,
		private int $minimumLowercaseChars = 2,
		private int $minimumDigits = 1,
		private int $minimumSpecialChars = 1
	) {}

	/**
	 * Checks whether a password of this length is long enough.
	 *
	 * How long is enough is decided by the policy.
	 *
	 * @param int $length the length to be checked
	 *
	 * @return bool true if the length is greater than or equal to the minimum required length, false otherwise
	 */
	public function isSatisfiedMinimumLength(int $length): bool
	{
		return $this->minimumLength <= $length;
	}

	/**
	 * Checks whether a password of this length is not too long.
	 *
	 * How long is too long is decided by the policy.
	 *
	 * @param int $length the length to be validated against the maximum allowed value
	 *
	 * @return bool returns true if the length is less than or equal to the maximum length, otherwise false
	 */
	public function isSatisfiedMaximumLength(int $length): bool
	{
		return $this->maximumLength >= $length;
	}

	/**
	 * Checks whether the password has enough uppercase letters.
	 *
	 * How many are enough is decided by the policy.
	 *
	 * @param string $password the password to be validated for an uppercase letter
	 *
	 * @return bool returns true if the password contains at least one uppercase letter, otherwise false
	 */
	public function isSatisfiedUppercase(string $password): bool
	{
		return preg_match_all('/[A-Z]/', $password) >= $this->minimumUppercaseChars;
	}

	/**
	 * Checks whether the password has enough lowercase letters.
	 *
	 * How many are enough is decided by the policy.
	 *
	 * @param string $password the password to check for the presence of lowercase letters
	 *
	 * @return bool returns true if the password contains one or more lowercase letters, otherwise false
	 */
	public function isSatisfiedLowercase(string $password): bool
	{
		return preg_match_all('/[a-z]/', $password) >= $this->minimumLowercaseChars;
	}

	/**
	 * Checks whether the password has enough digits.
	 *
	 * How many are enough is decided by the policy.
	 *
	 * @param string $password the password to be checked for the presence of a digit
	 *
	 * @return bool returns true if the password contains at least one digit, otherwise false
	 */
	public function isSatisfiedDigit(string $password): bool
	{
		return preg_match_all('/\d/', $password) >= $this->minimumDigits;
	}

	/**
	 * Checks whether the password has enough symbols.
	 *
	 * How many are enough is decided by the policy.
	 *
	 * @param string $password the password to evaluate
	 *
	 * @return bool returns true if the password contains a special character, otherwise false
	 */
	public function isSatisfiedSpecialCharacter(string $password): bool
	{
		return preg_match_all('/[\W_]/', $password) >= $this->minimumSpecialChars;
	}
}
