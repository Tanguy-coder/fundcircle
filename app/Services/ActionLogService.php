<?php

namespace App\Services;

use App\Gateway\ActionLogRepositoryInterface;
use App\Models\ActionLog;
use Illuminate\Database\Eloquent\Collection;

class ActionLogService
{
    protected ActionLogRepositoryInterface $repository;

    public function __construct(ActionLogRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAllActionLogs(): Collection
    {
        return $this->repository->getAll();
    }

    public function getActionLogById(int $id): ?ActionLog
    {
        return $this->repository->getById($id);
    }

    public function createActionLog(array $data): ActionLog
    {
        return $this->repository->save($data);
    }

    public function updateActionLog(int $id, array $data): ActionLog
    {
        return $this->repository->update($id, $data);
    }

    public function deleteActionLog(int $id): bool
    {
        return $this->repository->delete($id);
    }
}