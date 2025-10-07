<?php

namespace App\Gateway;

use App\Models\ActionLog;
use Illuminate\Database\Eloquent\Collection;

interface ActionLogRepositoryInterface
{
    public function getAll(): Collection;
    public function getById(int $id): ?ActionLog;
    public function save(array $data): ActionLog;
    public function update(int $id, array $data): ActionLog;
    public function delete(int $id): bool;
}