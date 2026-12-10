<?php
// app/Middlewares/EnsureOnboarded.php

namespace App\Middlewares;

use App\Core\Database;

class EnsureOnboarded
{
    public function handle(): bool
    {
        if (!is_auth()) {
            redirect('/login');
            return false;
        }

        $user = auth_user();
        if (($user['role'] ?? '') === 'user') {
            // Cek status onboarding terkini dari database
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("SELECT onboarding_selesai FROM users WHERE id_user = ?");
            $stmt->execute([$user['id_user']]);
            $isOnboarded = (bool)$stmt->fetchColumn();

            if (!$isOnboarded) {
                redirect('/onboarding/genre');
                return false;
            }
        }

        return true;
    }
}
