<?php

declare(strict_types=1);

namespace App\Core;

class Model
{
    protected Database $db;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function find(int|string $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->fetch($sql, [$id]);
    }

    public function findAll(array $conditions = [], string $orderBy = 'id DESC', int $limit = 0, int $offset = 0): array
    {
        $where = '1=1';
        $params = [];

        foreach ($conditions as $field => $value) {
            if (is_array($value)) {
                $operator = $value[0] ?? '=';
                $val = $value[1] ?? null;
                $where .= " AND {$field} {$operator} ?";
                $params[] = $val;
            } else {
                $where .= " AND {$field} = ?";
                $params[] = $value;
            }
        }

        $sql = "SELECT * FROM {$this->table} WHERE {$where} ORDER BY {$orderBy}";

        if ($limit > 0) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function create(array $data): string
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->db->insert($this->table, $data);
    }

    public function update(int|string $id, array $data): int
    {
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->db->update(
            $this->table,
            $data,
            "{$this->primaryKey} = ?",
            [$id]
        );
    }

    public function delete(int|string $id): int
    {
        return $this->db->delete(
            $this->table,
            "{$this->primaryKey} = ?",
            [$id]
        );
    }

    public function count(array $conditions = []): int
    {
        $where = '1=1';
        $params = [];

        foreach ($conditions as $field => $value) {
            if (is_array($value)) {
                $operator = $value[0] ?? '=';
                $val = $value[1] ?? null;
                $where .= " AND {$field} {$operator} ?";
                $params[] = $val;
            } else {
                $where .= " AND {$field} = ?";
                $params[] = $value;
            }
        }

        return $this->db->count($this->table, $where, $params);
    }

    public function exists(array $conditions): bool
    {
        return $this->count($conditions) > 0;
    }

    public function paginate(int $page = 1, int $perPage = 12, array $conditions = [], string $orderBy = 'id DESC'): array
    {
        $total = $this->count($conditions);
        $totalPages = (int) ceil($total / $perPage);
        $currentPage = max(1, min($page, $totalPages));
        $offset = ($currentPage - 1) * $perPage;

        $data = $this->findAll($conditions, $orderBy, $perPage, $offset);

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $currentPage,
            'total_pages' => $totalPages,
        ];
    }

    public function query(string $sql, array $params = []): array
    {
        return $this->db->fetchAll($sql, $params);
    }

    public function querySingle(string $sql, array $params = []): ?array
    {
        return $this->db->fetch($sql, $params);
    }
}
