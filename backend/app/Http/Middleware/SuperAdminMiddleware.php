<?php

namespace App\Http\Middleware;

/**
 * SuperAdminMiddleware — only super_admin may pass.
 */
class SuperAdminMiddleware
{
    public function handle(): void
    {
        (new JWTMiddleware())->handle();

        if (($_SERVER['user_role'] ?? '') !== 'super_admin') {
            http_response_code(403);
            echo json_encode(['message' => 'Super-admin access required']);
            exit;
        }
    }
}
