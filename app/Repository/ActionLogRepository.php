<?php

namespace App\Repository;

use App\Gateway\ActionLogRepositoryInterface;
use App\Models\ActionLog;
use Illuminate\Database\Eloquent\Collection;

class ActionLogRepository implements ActionLogRepositoryInterface
{
    protected ActionLog $model;

    public function __construct(ActionLog $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getById(int $id): ?ActionLog
    {
        return $this->model->find($id);
    }

    public function save(array $data): ActionLog
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): ActionLog
    {
        $actionLog = $this->model->findOrFail($id);
        $actionLog->update($data);
        return $actionLog;
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }
}