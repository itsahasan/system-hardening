<?php

namespace App\Repositories;

use App\Database;
use PDO;

class ComicRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function all(array $filters = []): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = '(serie LIKE ? OR title LIKE ? OR number LIKE ?)';
            $search  = '%' . $filters['search'] . '%';

            array_push($params, $search, $search, $search);
        }

        $sql = 'SELECT c.*, u.name AS created_by_name
                FROM comics c
                LEFT JOIN users u ON u.id = c.created_by';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY c.created_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT c.*, u.name AS created_by_name
             FROM comics c
             LEFT JOIN users u ON u.id = c.created_by
             WHERE c.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO comics (serie, number, title, description, cover_image, created_by)
             VALUES (:serie, :number, :title, :description, :cover_image, :created_by)'
        );
        $stmt->execute([
            ':serie'       => trim($data['serie']),
            ':number'      => trim($data['number'] ?? ''),
            ':title'       => trim($data['title'] ?? ''),
            ':description' => $data['description'] ?? null,
            ':cover_image' => $data['cover_image'] ?? null,
            ':created_by'  => $data['created_by']  ?? null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [];
        foreach (['serie', 'number', 'title', 'description', 'cover_image'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[]          = "$field = :$field";
                $params[":$field"] = is_string($data[$field]) ? trim($data[$field]) : $data[$field];
            }
        }
        if (empty($fields)) return false;
        $params[':id'] = $id;
        $stmt          = $this->pdo->prepare('UPDATE comics SET ' . implode(', ', $fields) . ' WHERE id = :id');
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM comics WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
