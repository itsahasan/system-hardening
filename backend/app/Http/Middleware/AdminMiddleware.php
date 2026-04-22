<?php

namespace App\Http\Middleware;

/**
 * AdminMiddleware — allows super_admin and admin roles.
 * Runs JWTMiddleware first to decode the token.
 */
class AdminMiddleware
{
    public function handle(): void
    {
        (new JWTMiddleware())->handle();

        $role = $_SERVER['user_role'] ?? '';
        if (!in_array($role, ['super_admin', 'admin'], true)) {
            http_response_code(403);
            echo json_encode(['message' => 'Admin access required']);
            exit;
        }
    }
}
