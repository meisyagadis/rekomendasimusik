<?php
// app/Middlewares/GuestMiddleware.php

namespace App\Middlewares;

class GuestMiddleware
{
    public function handle(): bool
    {
        if (is_auth()) {
            $user = auth_user();
            if ($user['role'] === 'admin') {
                redirect('/admin');
            } else {
                redirect('/dashboard');
            }
            return false;
        }
        return true;
    }
}
