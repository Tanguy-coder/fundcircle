<?php

namespace App\Livewire\Pages\ActionLogs;

use App\Models\ActionLog;
use Livewire\Component;

class ViewActionLogs extends Component
{
    public function render()
    {
        $actionLogs = ActionLog::orderByDesc('created_at')->get();
        return view('livewire.pages.action-logs.view-action-logs', compact('actionLogs'))
            ->layout('layouts.base', ['title' => 'Journal des Actions']);
    }
}
