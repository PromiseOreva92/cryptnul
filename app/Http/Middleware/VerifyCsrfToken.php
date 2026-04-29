<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
         'auth_user',
        'new_user',
        'purchase',
        'new_card',
        'send',
        'receive',
        'change_password',
        'submit_kyc',
    ];
}
