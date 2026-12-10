<?php
// app/Middlewares/EnsureRoleAdmin.php

namespace App\Middlewares;

class EnsureRoleAdmin
{
    public function handle(): bool
    {
        if (!is_auth()) {
            redirect('/login');
            return false;
        }

        $user = auth_user();
        if (($user['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo "<div style='font-family:sans-serif; text-align:center; padding:50px;'>";
            echo "<h1 style='color:#ef4444;'>403 - Akses Ditolak</h1>";
            echo "<p>Halaman ini hanya dapat diakses oleh Administrator.</p>";
            echo "<a href='" . url('/dashboard') . "' style='color:#10b981; text-decoration:none;'>Kembali ke Dashboard User</a>";
            echo "</div>";
            return false;
        }

        return true;
    }
}
