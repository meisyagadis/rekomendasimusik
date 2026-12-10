<?php
// app/Middlewares/EnsureRoleUser.php

namespace App\Middlewares;

class EnsureRoleUser
{
    public function handle(): bool
    {
        if (!is_auth()) {
            redirect('/login');
            return false;
        }

        $user = auth_user();
        if (($user['role'] ?? '') !== 'user') {
            redirect('/admin');
            return false;
        }

        return true;
    }
}
