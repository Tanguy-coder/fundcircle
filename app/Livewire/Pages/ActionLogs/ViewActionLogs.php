<?php

namespace App\Livewire\Pages\ActionLogs;

use App\Models\ActionLog;
use Livewire\Component;

class ViewActionLogs extends Component
{
    public function render()
    {
        $actionLogs = ActionLog::all(); // Fetch all action logs

        return view('livewire.pages.action-logs.view-action-logs', [
            'actionLogs' => $actionLogs,
        ])->layout('layouts.base', ['title' => 'Consultation des Logs d\'Action']);
    }
}
