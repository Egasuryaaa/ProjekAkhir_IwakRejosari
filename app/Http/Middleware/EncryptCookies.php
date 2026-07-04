<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * auth_token dikecualikan karena cookie ini di-set oleh JavaScript
     * di sisi client (Flutter web / frontend JS), sehingga tidak
     * melewati proses enkripsi Laravel saat dibuat.
     *
     * @var array<int, string>
     */
    protected $except = [
        'auth_token',
    ];
}
