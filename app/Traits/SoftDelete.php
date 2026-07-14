<?php

declare(strict_types=1);

namespace App\Traits;

trait SoftDelete
{
    public function softDelete(int|string $id): bool
    {
        return $this->update($id, ['deleted_at' => date('Y-m-d H:i:s')]) > 0;
    }

    public function restore(int|string $id): bool
    {
        return $this->update($id, ['deleted_at' => null]) > 0;
    }

    public function forceDelete(int|string $id): int
    {
        return $this->delete($id);
    }

    public function trashed(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC"
        );
    }
}
