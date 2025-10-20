<?php

namespace App\Observers;

use App\Models\ActionLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ModelObserver
{
    private function logAction(string $action, Model $model, array $details)
    {
        if (!Auth::check()) {
            return;
        }

        $user = Auth::user();
        $username = $user->name ?? $user->email;

        ActionLog::create([
            'username' => Auth::user()->telephone1 ?? Auth::user()->email,
            'action' => $action,
            'description' => 'Model: ' . get_class($model) . ' | Details: ' . json_encode($details, JSON_PRETTY_PRINT),
        ]);
    }

    public function created(Model $model)
    {
        $this->logAction('MODEL-' . strtoupper(class_basename($model)) . '_CREATED', $model, $model->toArray());
    }

    public function updated(Model $model)
    {
        $changes = [
            'before' => $model->getOriginal(),
            'after' => $model->getAttributes(),
        ];
        $this->logAction('MODEL-' . strtoupper(class_basename($model)) . '_UPDATED', $model, $changes);
    }

    public function deleted(Model $model)
    {
        $this->logAction('MODEL_' . strtoupper(class_basename($model)) . '_DELETED', $model, $model->toArray());
    }
}
