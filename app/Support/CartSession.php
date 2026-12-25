<?php

namespace App\Support;

use Illuminate\Support\Str;

final class CartSession
{
    public static function key(): string
    {
        // Keep the cart through session ID regeneration at login. Logout clears it.
        if (!session()->has('cart_key')) {
            session()->put('cart_key', (string) Str::uuid());
        }

        return session()->get('cart_key');
    }
}
