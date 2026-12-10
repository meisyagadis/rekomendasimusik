<?php
// app/Middlewares/AuthMiddleware.php

namespace App\Middlewares;

class AuthMiddleware
{
    public function handle(): bool
    {
        if (!is_auth()) {
            set_flash('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            redirect('/login');
            return false;
        }
        return true;
    }
}
