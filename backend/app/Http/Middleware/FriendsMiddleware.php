<?php

namespace App\Http\Middleware;

/**
 * FriendsMiddleware — any authenticated user (friends, admin, super_admin).
 */
class FriendsMiddleware
{
    public function handle(): void
    {
        (new JWTMiddleware())->handle();

        $role = $_SERVER['user_role'] ?? '';
        if (!in_array($role, ['friends', 'admin', 'super_admin'], true)) {
            http_response_code(403);
            echo json_encode(['message' => 'Authentication required']);
            exit;
        }
    }
}
