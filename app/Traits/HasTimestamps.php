<?php

declare(strict_types=1);

namespace App\Traits;

trait HasTimestamps
{
    public function getCreatedAt(): string
    {
        return $this->attributes['created_at'] ?? '';
    }

    public function getUpdatedAt(): string
    {
        return $this->attributes['updated_at'] ?? '';
    }

    public function setCreatedAt(string $date): void
    {
        $this->attributes['created_at'] = $date;
    }

    public function setUpdatedAt(string $date): void
    {
        $this->attributes['updated_at'] = $date;
    }

    public function touchTimestamps(): void
    {
        $now = date('Y-m-d H:i:s');
        $this->setUpdatedAt($now);

        if (empty($this->getCreatedAt())) {
            $this->setCreatedAt($now);
        }
    }
}
