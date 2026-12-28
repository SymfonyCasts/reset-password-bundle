<?php

/*
 * This file is part of the SymfonyCasts ResetPasswordBundle package.
 * Copyright (c) SymfonyCasts <https://symfonycasts.com/>
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace SymfonyCasts\Bundle\ResetPassword;

use SymfonyCasts\Bundle\ResetPassword\Exception\ResetPasswordExceptionInterface;
use SymfonyCasts\Bundle\ResetPassword\Model\ResetPasswordRequestInterface;
use SymfonyCasts\Bundle\ResetPassword\Model\ResetPasswordToken;

/**
 * Generates and validates the tokens that let users reset their password.
 *
 * @author Jesse Rushlow <jr@rushlow.dev>
 * @author Ryan Weaver   <ryan@symfonycasts.com>
 *
 * @template TUser of object = object
 *
 * @method ResetPasswordToken                   generateFakeResetToken(?int $resetRequestLifetime = null) Generates a fake ResetPasswordToken.
 * @method ResetPasswordRequestInterface<TUser> validateTokenAndFetchRequest(string $fullToken)           Validates a reset request and fetches it from persistence.
 */
interface ResetPasswordHelperInterface
{
    /**
     * Generate a new ResetPasswordToken that can be provided to the user.
     *
     * This method must also persist the token information to storage so that
     * the validateTokenAndFetchUser() method can verify the token validity
     * and removeResetRequest() can eventually invalidate it by removing it
     * from storage.
     *
     * @param TUser                $user
     * @param ?int                 $resetRequestLifetime Override the default (to be added to interface in 2.0)
     * @param array<string, mixed> $context              Context passed to the repository's createResetPasswordRequest() (to be added to interface in 2.0)
     *
     * @throws ResetPasswordExceptionInterface
     */
    public function generateResetToken(object $user/* , ?int $resetRequestLifetime = null, array $context = [] */): ResetPasswordToken;

    /**
     * Validate a reset request and fetch the user from persistence.
     *
     * The token provided to the user from generateResetToken() is validated
     * against a token stored in persistence. If the token cannot be validated,
     * a ResetPasswordExceptionInterface instance should be thrown.
     *
     * @param string $fullToken selector string + verifier string provided by the user
     *
     * @return TUser
     *
     * @throws ResetPasswordExceptionInterface
     */
    public function validateTokenAndFetchUser(string $fullToken): object;

    /**
     * Remove a password reset request token from persistence.
     *
     * Intended to be used after validation - this will typically remove
     * the token from storage so that it can't be used again.
     *
     * @param string $fullToken selector string + verifier string provided by the user
     */
    public function removeResetRequest(string $fullToken): void;

    /**
     * Get the length of time in seconds a token is valid.
     */
    public function getTokenLifetime(): int;
}
