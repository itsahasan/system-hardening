<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\ComicService;

class ComicController extends Controller
{
    private ComicService $service;

    public function __construct()
    {
        $this->service = new ComicService();
    }

    /** GET /comics — authenticated friends/admin/super_admin */
    public function index(): void
    {
        $filters = ['search' => $_GET['search'] ?? ''];
        $this->json($this->service->getAll($filters));
    }

    /** GET /comics/:id */
    public function show(int $id): void
    {
        $result = $this->service->getOne($id);
        $code   = isset($result['error']) ? ($result['code'] ?? 404) : 200;
        unset($result['code']);
        $this->json($result, $code);
    }

    /** POST /comics — admin/super_admin */
    public function store(): void
    {
        $data = $this->getJson();

        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->json([
                'error'   => true,
                'message' => 'Validation failed',
                'errors'  => $errors
            ], 422);
            return;
        }

        echo json_encode($data);
        $userId = (int) ($_SERVER['user_id'] ?? 0);
        $result = $this->service->create($data, $userId);
        $code   = isset($result['error']) ? ($result['code'] ?? 400) : 201;
        unset($result['code']);
        $this->json($result, $code);
    }

    /** PUT /comics/:id — admin/super_admin */
    public function update(int $id): void
    {
        $data = $this->getJson();

        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->json([
                'error'   => true,
                'message' => 'Validation failed',
                'errors'  => $errors
            ], 422);
            return;
        }

        $result = $this->service->update($id, $data);
        $code   = isset($result['error']) ? ($result['code'] ?? 400) : 200;
        unset($result['code']);
        $this->json($result, $code);
    }

    /** DELETE /comics/:id — admin/super_admin */
    public function destroy(int $id): void
    {
        $result = $this->service->delete($id);
        $code   = isset($result['error']) ? ($result['code'] ?? 400) : 200;
        unset($result['code']);
        $this->json($result, $code);
    }

    /**
     * Summary of validate
     * @param array $data
     * @return string[]
     */
    private function validate(array $data): array
    {
        $errors = [];

        // Serie (required)
        if (empty($data['serie']) || !is_string($data['serie'])) {
            $errors['serie'] = 'Series is required.';
        } elseif (strlen(trim($data['serie'])) < 2) {
            $errors['serie'] = 'Series must be at least 2 characters.';
        }

        // Number (optional but must be numeric if given)
        if (!empty($data['number'])) {
            if (!is_string($data['number'])) {
                $errors['number'] = 'Number must be a string.';
            } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $data['number'])) {
                $errors['number'] = 'Number must be alphanumeric (letters and numbers only).';
            }
        }

        // Title (optional)
        if (!empty($data['title']) && strlen($data['title']) > 255) {
            $errors['title'] = 'Title is too long.';
        }

        // Description (optional)
        if (!empty($data['description']) && strlen($data['description']) > 1000) {
            $errors['description'] = 'Description must be under 1000 characters.';
        }

        return $errors;
    }
}
