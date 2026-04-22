<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\AuthService;

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login(): void
    {
        $data   = $this->getJson();
        $result = $this->authService->login($data);
        $code   = $result['error'] ?? false ? ($result['code'] ?? 400) : 200;

        $this->json($result, $code);
    }

    public function refresh(): void
    {
        $data = $this->getJson();

        if (empty($data['refresh_token'])) {
            $this->json(['error' => 'Refresh token required'], 422);
            return;
        }

        $result = $this->authService->refreshToken($data['refresh_token']);

        $code = isset($result['error']) ? 401 : 200;

        $this->json($result, $code);
    }

    public function logout(): void
    {
        $token = $this->extractBearerToken();
        if (!$token) { $this->json(['message' => 'No token'], 400); return; }
        $result = $this->authService->logout($token);
        $this->json($result);
    }

    private function extractBearerToken(): ?string
    {
        $header = null;
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            $header  = $headers['Authorization'] ?? $headers['authorization'] ?? null;
        }
        $header = $header ?? $_SERVER['HTTP_AUTHORIZATION'] ?? null;
        if ($header && preg_match('/Bearer\s(\S+)/', $header, $m)) return $m[1];
        return null;
    }
}
