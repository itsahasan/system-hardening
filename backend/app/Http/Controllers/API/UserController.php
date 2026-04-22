<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\UserService;

class UserController extends Controller
{
    private UserService $service;

    public function __construct()
    {
        $this->service = new UserService();
    }

    public function index(): void
    {
        $this->json($this->service->getAll());
    }

    public function store(): void
    {
        $data = $this->getJson();

         $errors = $this->validateUser($data, false);

        if (!empty($errors)) {
            $this->json([
                'error'   => true,
                'message' => 'Validation failed',
                'errors'  => $errors
            ], 422);
            return;
        }

        $actorRole = $_SERVER['user_role'] ?? '';
        $result    = $this->service->create($data, $actorRole);
        $code      = isset($result['error']) ? ($result['code'] ?? 400) : 201;
        unset($result['code']);
        $this->json($result, $code);
    }

    public function update(int $id): void
    {
        $data = $this->getJson();

        $errors = $this->validateUser($data, true);

        if (!empty($errors)) {
            $this->json([
                'error'   => true,
                'message' => 'Validation failed',
                'errors'  => $errors
            ], 422);
            return;
        }
        $actorRole = $_SERVER['user_role'] ?? '';
        $result    = $this->service->update($id, $data, $actorRole);
        $code      = isset($result['error']) ? ($result['code'] ?? 400) : 200;
        unset($result['code']);
        $this->json($result, $code);
    }

    public function toggleStatus(int $id): void
    {
        $actorRole = $_SERVER['user_role'] ?? '';
        $result    = $this->service->toggleStatus($id, $actorRole);
        $code      = isset($result['error']) ? ($result['code'] ?? 400) : 200;
        unset($result['code']);
        $this->json($result, $code);
    }

    public function destroy(int $id): void
    {
        $actorRole = $_SERVER['user_role'] ?? '';
        $result    = $this->service->delete($id, $actorRole);
        $code      = isset($result['error']) ? ($result['code'] ?? 400) : 200;
        unset($result['code']);
        $this->json($result, $code);
    }

    private function validateUser(array $data, bool $isUpdate = false): array
    {
        $errors = [];

        // Name
        if (empty($data['name'])) {
            $errors['name'] = 'Name is required.';
        } elseif (strlen($data['name']) < 2) {
            $errors['name'] = 'Name must be at least 2 characters.';
        }

        // Username
        if (empty($data['username'])) {
            $errors['username'] = 'Username is required.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $data['username'])) {
            $errors['username'] = 'Username can only contain letters, numbers and underscore.';
        }

        // Email
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format.';
        }

        // Password (different rules for create vs update)
        if (!$isUpdate || !empty($data['password'])) {
            if (empty($data['password'])) {
                $errors['password'] = 'Password is required.';
            } elseif (!$this->isStrongPassword($data['password'])) {
                $errors['password'] = 'Password must be 8+ chars with uppercase, lowercase, number & symbol.';
            }

            // Confirm password
            if (empty($data['confirm_password'])) {
                $errors['confirm_password'] = 'Confirm password is required.';
            } elseif ($data['password'] !== $data['confirm_password']) {
                $errors['confirm_password'] = 'Passwords do not match.';
            }
        }

        return $errors;
    }

    private function isStrongPassword(string $password): bool
    {
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password);
    }

    public function profile(): void
    {
        $userId = $_SERVER['user_id'] ?? null;

        if (!$userId) {
            $this->json(['error' => 'Unauthorized'], 401);
            return;
        }

        $user = $this->service->findById($userId);

        $this->json([
            'user' => $user
        ]);
    }

    public function updateProfile(): void
    {
        $userId = $_SERVER['user_id'] ?? null;

        if (!$userId) {
            $this->json(['error' => 'Unauthorized'], 401);
            return;
        }

        $data = $this->getJson();

        // validate (update mode)
        $errors = $this->validateUser($data, true);

        if (!empty($errors)) {
            $this->json([
                'error'  => true,
                'errors' => $errors
            ], 422);
            return;
        }

        $result = $this->service->update($userId, $data, 'self');

        $code = isset($result['error']) ? 400 : 200;

        $this->json($result, $code);
    }
}
