<?php
// app/Core/Controller.php

namespace App\Core;

abstract class Controller
{
    /**
     * Render view template dengan data
     */
    protected function view(string $viewPath, array $data = []): void
    {
        extract($data);
        
        $fullPath = __DIR__ . '/../../resources/views/' . str_replace('.', '/', $viewPath) . '.php';
        
        if (!file_exists($fullPath)) {
            die("View template tidak ditemukan: {$viewPath} ({$fullPath})");
        }

        require $fullPath;
    }

    /**
     * Respon JSON
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        json_response($data, $statusCode);
    }
}
