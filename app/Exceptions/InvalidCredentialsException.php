<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;

/**
 * Wrong email or password on login, as opposed to a missing or invalid token.
 */
class InvalidCredentialsException extends AuthenticationException
{
    public function __construct()
    {
        parent::__construct('بيانات الدخول غير صحيحة.');
    }
}
