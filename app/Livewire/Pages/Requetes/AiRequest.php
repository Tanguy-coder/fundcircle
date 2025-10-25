<?php

namespace App\Livewire\Pages\Requetes;

use App\Models\AiRequestLog;
use App\Services\AiService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AiRequest extends Component
{
    public string $prompt = '';
    public string $viewMode = 'prompt'; // 'prompt' ou 'response'
    public string $displayedResponse = '';
    public bool $isLoading = false;
    public bool $isOnline = true;

    public $queryResult = null;
    public ?string $queryError = null;
    public ?string $activePrompt = null;
    public array $history = [];


    protected array $rules = [
        'prompt' => 'required|string|min:3',
    ];

    protected array $messages = [
        'prompt.required' => 'Veuillez entrer votre demande.',
        'prompt.min' => 'La demande doit contenir au moins 3 caractères.',
    ];

    public function mount()
    {
        $this->viewMode = 'prompt';
        $this->isOnline = true; // You should probably implement a real check for this
        $this->loadHistory();
    }

    public function loadHistory()
    {
        $this->history = AiRequestLog::where('user_id', Auth::id())
            ->latest()
            ->take(10)
            ->get()
            ->values()
            ->all();
    }

    public function reusePrompt(string $prompt)
    {
        $this->prompt = $prompt;
    }

    private function handleRequest(callable $serviceCall, bool $isQuery = false)
    {
        $this->validate();
        $this->activePrompt = $this->prompt;
        $aiService = app(AiService::class);

        if (!$aiService->isAvailable()) {
            session()->flash('error', 'Service IA non configuré.');
            return;
        }

        $this->isLoading = true;
        $this->viewMode = 'response';
        $this->displayedResponse = '';
        $this->queryResult = null;
        $this->queryError = null;

        $result = $serviceCall($aiService, $this->prompt);
        $this->isLoading = false;
        $logPrompt = ($isQuery ? '[Query] ' : '') . $this->prompt;

        if ($result['success']) {
            if ($isQuery) {
                $this->queryResult = $result['data'];
                $this->displayedResponse = json_encode($result['data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            } else {
                $this->displayedResponse = $result['data'];
            }

            AiRequestLog::create([
                'user_id' => Auth::id(),
                'prompt' => $logPrompt,
                'response' => $this->displayedResponse,
                'status' => 'success',
            ]);
        } else {
            $this->queryError = $result['error'];
            $this->displayedResponse = 'Erreur: ' . $result['error'];

            AiRequestLog::create([
                'user_id' => Auth::id(),
                'prompt' => $logPrompt,
                'response' => '', // Keep response empty on failure
                'status' => 'error',
                'error_message' => $result['error'],
            ]);
        }

        $this->prompt = ''; // Clear prompt after request
        $this->loadHistory(); // Refresh history
    }

    public function submit()
    {
        $this->handleRequest(function (AiService $service, string $prompt) {
            return $service->generateContent($prompt, [
                'temperature' => 0.7,
                'maxOutputTokens' => 2048,
            ]);
        }, false);
    }

    public function executeQuery()
    {
        $this->handleRequest(function (AiService $service, string $prompt) {
            return $service->getEloquentResponse($prompt);
        }, true);
    }

    public function editPrompt()
    {
        $this->prompt = $this->activePrompt; // Restore the prompt for editing
        $this->viewMode = 'prompt';
        $this->isLoading = false;
        $this->displayedResponse = '';
        $this->queryResult = null;
        $this->queryError = null;
        $this->activePrompt = null; // Clear the active prompt display
    }

    public function render()
    {
        return view('livewire.pages.requetes.ai-request')->layout('layouts.base', [
            'title' => 'Requête IA',
        ]);
    }
}