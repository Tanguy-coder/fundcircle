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

    private function handleRequest(callable $serviceCall)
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
        $logPrompt = '[Query] ' . $this->prompt;

        if ($result['success']) {
            $this->queryResult = $result['data']['rawData']; // Store the raw array
            $this->displayedResponse = $result['data']['summary']; // Display the summary string

            AiRequestLog::create([
                'user_id' => Auth::id(),
                'prompt' => $logPrompt,
                'response' => is_string($this->displayedResponse) ? $this->displayedResponse : json_encode($this->displayedResponse),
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


    public function executeQuery()
    {
        // NOUVEAU: Détecter la demande de détails
        $detailsKeywords = ['détails', 'details', 'plus d\'infos', 'donne les détails', 'detail'];
        $prompt_lower = strtolower($this->prompt);
        $isDetailsRequest = false;
        foreach ($detailsKeywords as $keyword) {
            if (str_contains($prompt_lower, $keyword)) {
                $isDetailsRequest = true;
                break;
            }
        }

        if ($isDetailsRequest && $this->queryResult && $this->activePrompt) {
            $this->handleDetailsRequest();
            return;
        }

        $this->handleRequest(function (AiService $service, string $prompt) {
            return $service->getEloquentResponse($prompt, $this->history);
        });
    }

    private function handleDetailsRequest()
    {
        if (!is_array($this->queryResult)) {
            $this->displayedResponse = "Il n'y a pas de détails supplémentaires à afficher pour ce type de résultat (par exemple, un simple comptage ou une vérification d'existence).";
            $this->isLoading = false;
            $this->prompt = '';
            return;
        }

        $aiService = app(AiService::class);
        if (!$aiService->isAvailable()) {
            session()->flash('error', 'Service IA non configuré.');
            return;
        }

        $this->isLoading = true;

        // Appelle la nouvelle méthode du service
        $result = $aiService->formatAsDetailedNarrative($this->queryResult, $this->activePrompt);

        $this->isLoading = false;

        if ($result['success']) {
            $this->displayedResponse = $result['data'];
        } else {
            $this->queryError = $result['error'];
            $this->displayedResponse = 'Erreur lors de la génération des détails: ' . $result['error'];
        }

        $this->prompt = ''; // Vider le prompt après la requête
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

    public function regenerate()
    {
        if ($this->activePrompt) {
            $this->prompt = $this->activePrompt;
            $this->executeQuery();
        }
    }


    public function render()
    {
        return view('livewire.pages.requetes.ai-request')->layout('layouts.base', [
            'title' => 'Requête IA',
        ]);
    }
}