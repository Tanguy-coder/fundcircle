<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class AiService
{
    protected Client $client;
    protected ?string $apiKey;
    protected int $maxRetries = 4;
    protected int $timeout = 120;

    public function __construct()
    {
        $this->apiKey = config('services.ai.api_key');

        $this->client = new Client([
            'base_uri' => config('services.ai.base_uri', 'https://generativelanguage.googleapis.com/v1/'),
            'timeout' => $this->timeout,
            'connect_timeout' => 10,
            'http_errors' => false, // Gérer les erreurs HTTP manuellement
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }

    /**
     * Génère du contenu via l'API Gemini
     *
     * @param string $prompt
     * @param array $options Options supplémentaires (temperature, maxTokens, etc.)
     * @return array|null Retourne ['success' => bool, 'data' => string|null, 'error' => string|null]
     */
    public function generateContent(string $prompt, array $options = []): ?array
    {
        // Validation de la clé API
        if (empty($this->apiKey)) {
            Log::error('AI_API_KEY is not set in the environment variables.');
            return [
                'success' => false,
                'data' => null,
                'error' => 'Configuration de l\'API manquante'
            ];
        }

        // Validation et sanitisation du prompt
        $prompt = $this->sanitizePrompt($prompt);

        if (empty($prompt)) {
            return [
                'success' => false,
                'data' => null,
                'error' => 'Le prompt ne peut pas être vide'
            ];
        }

        // Vérifier la longueur du prompt
        if (strlen($prompt) > 30000) {
            return [
                'success' => false,
                'data' => null,
                'error' => 'Le prompt est trop long (max 30000 caractères)'
            ];
        }

        // Rate limiting avec cache
        if (!$this->checkRateLimit()) {
            return [
                'success' => false,
                'data' => null,
                'error' => 'Limite de requêtes atteinte. Veuillez réessayer dans quelques instants.'
            ];
        }

        // Construire le payload
        $payload = $this->buildPayload($prompt, $options);

        // Tentative avec retry
        return $this->makeRequestWithRetry($payload);
    }

    /**
     * Sanitise le prompt pour éviter les injections
     */
    protected function sanitizePrompt(string $prompt): string
    {
        // Supprimer les caractères de contrôle dangereux
        $prompt = trim($prompt);
        $prompt = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $prompt);

        return $prompt;
    }

    /**
     * Construit le payload de la requête
     */
    protected function buildPayload(string $prompt, array $options): array
    {
        return [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => $options['temperature'] ?? 0.7,
                'topK' => $options['topK'] ?? 40,
                'topP' => $options['topP'] ?? 0.95,
                'maxOutputTokens' => $options['maxOutputTokens'] ?? 2048,
            ],
            'safetySettings' => [
                [
                    'category' => 'HARM_CATEGORY_HARASSMENT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_HATE_SPEECH',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
            ]
        ];
    }

    /**
     * Effectue la requête avec retry
     */
    protected function makeRequestWithRetry(array $payload): array
    {
        $attempt = 0;
        $lastError = null;

        while ($attempt < $this->maxRetries) {
            try {
                $response = $this->client->post("models/gemini-2.5-flash:generateContent?key=" . $this->apiKey, [
                    'json' => $payload,
                ]);

                $statusCode = $response->getStatusCode();
                $body = $response->getBody()->getContents();

                // Vérifier le code de statut HTTP
                if ($statusCode !== 200) {
                    $lastError = "HTTP Error {$statusCode}: {$body}";
                    Log::warning("AI API returned non-200 status", [
                        'status' => $statusCode,
                        'body' => $body,
                        'attempt' => $attempt + 1
                    ]);

                    // Ne pas retry sur certaines erreurs
                    if (in_array($statusCode, [400, 401, 403, 404])) {
                        break;
                    }

                    $attempt++;
                    sleep(pow(2, $attempt)); // Exponential backoff
                    continue;
                }

                $data = json_decode($body, true);

                // Vérifier les erreurs JSON
                if (json_last_error() !== JSON_ERROR_NONE) {
                    Log::error('Failed to parse AI API response', [
                        'error' => json_last_error_msg(),
                        'body' => $body
                    ]);
                    return [
                        'success' => false,
                        'data' => null,
                        'error' => 'Erreur de décodage de la réponse'
                    ];
                }

                // Extraire le texte de la réponse
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $text = $data['candidates'][0]['content']['parts'][0]['text'];

                    // Vérifier le filtrage de contenu
                    if (isset($data['candidates'][0]['finishReason']) &&
                        $data['candidates'][0]['finishReason'] === 'SAFETY') {
                        return [
                            'success' => false,
                            'data' => null,
                            'error' => 'Le contenu a été filtré pour des raisons de sécurité'
                        ];
                    }

                    return [
                        'success' => true,
                        'data' => $text,
                        'error' => null
                    ];
                }

                Log::warning('AI API response did not contain expected text.', [
                    'response' => $data,
                    'attempt' => $attempt + 1
                ]);

                return [
                    'success' => false,
                    'data' => null,
                    'error' => 'Réponse inattendue de l\'API'
                ];

            } catch (GuzzleException $e) {
                $lastError = $e->getMessage();
                Log::error('Guzzle error calling AI API', [
                    'error' => $e->getMessage(),
                    'attempt' => $attempt + 1
                ]);

                $attempt++;
                if ($attempt < $this->maxRetries) {
                    sleep(pow(2, $attempt)); // Exponential backoff
                }
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::error('Unexpected error calling AI API', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                break; // Ne pas retry sur les erreurs inattendues
            }
        }

        return [
            'success' => false,
            'data' => null,
            'error' => "Échec après {$this->maxRetries} tentatives: {$lastError}"
        ];
    }

    /**
     * Vérifie le rate limiting
     */
    protected function checkRateLimit(): bool
    {
        $key = 'ai_service_rate_limit:' . request()->ip();
        $maxRequests = (int) config('services.ai.rate_limit', 60); // 60 requêtes
        $decayMinutes = (int) config('services.ai.rate_limit_decay', 1); // par minute

        $attempts = Cache::get($key, 0);

        if ($attempts >= $maxRequests) {
            return false;
        }

        Cache::put($key, $attempts + 1, now()->addMinutes($decayMinutes));

        return true;
    }

    /**
     * Vérifie si le service est disponible
     */
    public function isAvailable(): bool
    {
        return !empty($this->apiKey);
    }

    private function cleanEloquentCode($code)
    {
        // Supprimer les backticks, balises PHP, commentaires
        $code = str_replace(['```php', '```', '<?php', '?>'], '', $code);
        $code = preg_replace('/\/\*.*?\*\//s', '', $code);
        $code = preg_replace('/\/\/.*$/m', '', $code);
        $code = trim($code);

        // S'assurer que ça se termine par ;
        if (!str_ends_with($code, ';')) {
            $code .= ';';
        }

        return $code;
    }

    /**
     * Vérifie si le code Eloquent est sûr en utilisant une approche de liste blanche.
     */
    private function isQuerySafe($code): bool
    {
        Log::info('isQuerySafe received code', ['code' => $code, 'hex' => bin2hex($code), 'length' => strlen($code)]); // DEBUG LOG


        // Whitelist of safe, read-only Eloquent/Collection methods
        $safeMethods = [
            'get', 'first', 'find', 'value', 'pluck', 'count', 'sum', 'avg', 'max', 'min',
            'where', 'orWhere', 'whereIn', 'whereNotIn', 'whereNull', 'whereNotNull',
            'whereDate', 'whereMonth', 'whereDay', 'whereYear', 'whereTime', 'whereBetween', 'whereNotBetween',
            'orderBy', 'orderByDesc', 'groupBy', 'having', 'limit', 'offset', 'take', 'skip',
            'with', 'without', 'select', 'distinct', 'join', 'leftJoin', 'rightJoin',
            'crossJoin', 'oldest', 'latest', 'exists', 'doesntExist', 'when', 'unless',
            'firstOrFail', 'findOrFail', 'firstWhere', 'inRandomOrder',
            'paginate', 'simplePaginate',
            'toSql', // Safe for debugging
            'all', // Added for static calls like Model::all()
            'subYears', // Added for date manipulation
            'whereHas', // Added for relationship queries
            'selectRaw', // Added to allow raw select statements for AI generated queries
        ];

        // 1. Check for any obviously malicious code patterns
        $dangerousPatterns = [
            // Database manipulation
            '/\bdelete\s*\(?/i',
            '/\bupdate\s*\(?/i',
            '/\bcreate\s*\(?/i',
            '/\bsave\s*\(?/i',
            '/\binsert\s*\(?/i',
            '/\btruncate\s*\(?/i',
            '/\bdrop\s*\(?/i',
            '/\balter\s*\(?/i',
            '/\bDB::/i',
            '/\bSchema::/i',

            // Code execution / System access
            '/\beval\s*\(?/i', '/\bexec\s*\(?/i', '/\bsystem\s*\(?/i', '/\bshell_exec\s*\(?/i',
            '/\bpassthru\s*\(?/i', '/\bproc_open\s*\(?/i', '/\bpopen\s*\(?/i',
            '/\bfile_put_contents\s*\(?/i', '/\bfile_get_contents\s*\(?/i', '/\bunlink\s*\(?/i',
            '/\bfopen\s*\(?/i', '/\bfwrite\s*\(?/i', '/\bfread\s*\(?/i',
            '/\brmdir\s*\(?/i', '/\bmkdir\s*\(?/i',

            // Environment variable access
            '/\bgetenv\s*\(?/i', '/\b\$_ENV/i', '/\b\$_SERVER/i',
            '/\bconfig\s*\(?/i', '/\benv\s*\(?/i',

            // Reflection / Class manipulation
            '/\bReflectionClass/i', '/\bnew\s+[\w_]+\s*\(?\s*\$this->/i',
            '/\bcall_user_func/i', '/\bcall_user_func_array/i',
            '/\bmakeVisible/i', '/\bmakeHidden/i', '/\b\$hidden/i', '/\b\$visible/i',

            // Other potentially dangerous functions
            '/\bdie\s*\(?/i', '/\bexit\s*\(?/i', '/\bheader\s*\(?/i',
            '/\bredirect\s*\(?/i', '/\babort\s*\(?/i', '/\bApp::terminate/i', '/\bapp\(\)->terminate/i',
        ];
        foreach ($dangerousPatterns as $pattern) {
            if (preg_match($pattern, $code)) {
                Log::warning('Potentially dangerous pattern detected in query', ['pattern' => $pattern, 'code' => $code]);
                return false;
            }
        }

        // 2. Check that it starts with a valid model namespace
        if (!preg_match('/^\\\\?App\\\\Models\\\\[A-Z][a-zA-Z0-9_]+/', $code)) { // Corrected regex
             Log::warning('Query does not start with a valid App\\Models model.', ['code' => $code]);
             return false;
        }

        // 3. Extract and check all method calls against the whitelist
        // Extract dynamic method calls (->method())
        preg_match_all('/->([a-zA-Z_][a-zA-Z0-9_]*)\s*\(/', $code, $matchesDynamic);
        $calledMethods = $matchesDynamic[1];

        // Extract static method calls (::method() or ::method->)
        preg_match_all('/::([a-zA-Z_][a-zA-Z0-9_]*)(?=\s*\(|\s*->)/', $code, $matchesStatic);
        $calledMethods = array_merge($calledMethods, $matchesStatic[1]);

        foreach ($calledMethods as $method) {
            if (!in_array($method, $safeMethods)) {
                Log::warning('Disallowed method call in query', ['method' => $method, 'code' => $code]);
                return false;
            }
        }

        return true;
    }

    /**
     * Génère et exécute une requête Eloquent de manière sécurisée.
     */
    public function getEloquentResponse(string $prompt, array $history = []): array
    {
        // Étape 1: Obtenir le schéma de la base de données de manière sécurisée
        $schema = $this->getDatabaseSchema();

        // NOUVEAU: Construire l'historique de la conversation
        $historyString = '';
        if (!empty($history)) {
            $historyString .= "=== HISTORIQUE DE LA CONVERSATION (pour le contexte) ===\n\n";
            // Prendre les 3 derniers échanges, les mettre dans l'ordre chronologique
            $recentHistory = array_slice(array_reverse($history), 0, 3);
            foreach ($recentHistory as $entry) {
                $historyString .= "Humain: " . ($entry['prompt'] ?? '') . "\n";
                // On ne met la réponse de l'IA que si elle était réussie
                if (($entry['status'] ?? 'error') === 'success') {
                    $historyString .= "IA: " . ($entry['response'] ?? '') . "\n\n";
                }
            }
            $historyString .= "=== FIN DE L'HISTORIQUE ===\n\n";
        }

        $fullPrompt = $historyString // Ajout de l'historique
        . "En te basant sur le schéma de base de données suivant:\n\n"
        . $schema
        . "\n\n=== INSTRUCTIONS STRICTES ===\n\n"

        . "1. FORMAT DE SORTIE:\n"
        . "   - Génère UNIQUEMENT une seule ligne de code Eloquent PHP\n"
        . "   - Le code DOIT commencer par '\\App\\Models\\'\n"
        . "   - PAS de balises ``` ou ```php\n"
        . "   - PAS de <?php ou ?>\n"
        . "   - PAS d'explications, commentaires ou texte supplémentaire\n"
        . "   - PAS de retours à la ligne multiples (une seule ligne logique)\n\n"

        . "2. TYPES DE REQUÊTES:\n"
        . "   - Pour une LISTE/COLLECTION : utilise ->get() ou ->paginate()\n"
        . "   - Pour UN SEUL élément : utilise ->first() ou ->find()\n"
        . "   - Pour un NOMBRE/COMPTAGE : utilise ->count()\n"
        . "   - Pour une SOMME : utilise ->sum('colonne')\n"
        . "   - Pour une MOYENNE : utilise ->avg('colonne')\n"
        . "   - Pour un MAXIMUM : utilise ->max('colonne')\n"
        . "   - Pour un MINIMUM : utilise ->min('colonne')\n"
        . "   - Pour VÉRIFIER L'EXISTENCE : utilise ->exists()\n"
        . "   - Pour des VALEURS UNIQUES : utilise ->pluck('colonne') ou ->distinct()->pluck('colonne')\n\n"

        . "3. RELATIONS ET JOINTURES:\n"
        . "   - Utilise with() pour le eager loading des relations : ->with('relation')\n"
        . "   - Pour des relations multiples : ->with(['relation1', 'relation2'])\n"
        . "   - Pour des relations imbriquées : ->with('relation.sousRelation')\n"
        . "   - Pour compter les relations : ->withCount('relation')\n"
        . "   - Pour filtrer sur les relations : ->whereHas('relation', function(\$q) { \$q->where(...); })\n"
        . "   - Pour des jointures complexes : ->join('table', 'table1.id', '=', 'table2.foreign_id')\n\n"
        . "   - Quand l'utilisateur demande une information qui n'est pas dans la table principale, utilise les relations pour récupérer l'information depuis les tables liées. Par exemple, si l'utilisateur demande le nom du collecteur, utilise la relation `collecteur` sur le modèle `Collecte`\n\n"

        . "4. FILTRES ET CONDITIONS:\n"
        . "   - Dates : ->whereDate(), ->whereMonth(), ->whereYear(), ->whereBetween()\n"
        . "   - Recherche : ->where('colonne', 'LIKE', '%valeur%')\n"
        . "   - Conditions multiples : ->where()->orWhere()\n"
        . "   - Null/NotNull : ->whereNull(), ->whereNotNull()\n"
        . "   - In/NotIn : ->whereIn('colonne', [valeurs]), ->whereNotIn()\n"
        . "   - Sous-requêtes : ->whereIn('id', function(\$q) { ... })\n\n"

        . "5. TRI ET LIMITATION:\n"
        . "   - Tri croissant : ->orderBy('colonne', 'asc')\n"
        . "   - Tri décroissant : ->orderBy('colonne', 'desc') ou ->latest('colonne')\n"
        . "   - Tri multiple : ->orderBy('col1')->orderBy('col2')\n"
        . "   - Les plus récents : ->latest() (utilise created_at par défaut)\n"
        . "   - Les plus anciens : ->oldest()\n"
        . "   - Limitation : ->limit(n) ou ->take(n)\n"
        . "   - Pagination : ->paginate(n)\n\n"

        . "6. AGRÉGATIONS ET GROUPEMENTS:\n"
        . "   - Grouper : ->groupBy('colonne')\n"
        . "   - Sélectionner colonnes spécifiques : ->select('col1', 'col2')\n"
        . "   - Calculs avec select : ->selectRaw('COUNT(*) as total')\n"
        . "   - Distinct : ->distinct()\n\n"

        . "7. SÉCURITÉ ET BONNES PRATIQUES:\n"
        . "   - JAMAIS de requêtes de modification (INSERT, UPDATE, DELETE)\n"
        . "   - LECTURE SEULE uniquement\n"
        . "   - Utilise toujours des paramètres liés, jamais de concaténation directe de variables\n"
        . "   - Pour les dates d'aujourd'hui : utilise now(), today(), Carbon::now(), Carbon::today()\n\n"

        . "8. GESTION DES CAS SPÉCIAUX:\n"
        . "   - Recherche insensible à la casse : ->whereRaw('LOWER(colonne) LIKE ?', ['%'.strtolower(\$valeur).'%'])\n"
        . "   - Plusieurs mots-clés : chaîner plusieurs ->where() avec LIKE\n"
        . "   - Intervalles de dates : ->whereBetween('date', [debut, fin])\n"
        . "   - N derniers jours : ->where('created_at', '>=', now()->subDays(n))\n"
        . "   - Ce mois-ci : ->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)\n\n"

        . "9. EXEMPLES DE PATTERNS COURANTS:\n"
        . "   - Liste complète : \\App\\Models\\User::all()\n"
        . "   - Liste filtrée : \\App\\Models\\User::where('active', 1)->get()\n"
        . "   - Avec relations : \\App\\Models\\Post::with('author')->latest()->get()\n"
        . "   - Recherche : \\App\\Models\\Product::where('name', 'LIKE', '%search%')->get()\n"
        . "   - Comptage : \\App\\Models\\Order::where('status', 'completed')->count()\n"
        . "   - Top N : \\App\\Models\\Product::orderBy('sales', 'desc')->limit(10)->get()\n"
        . "   - Agrégation : \\App\\Models\\Order::where('user_id', 1)->sum('total')\n\n"

        . "10. IMPORTANT:\n"
        . "   - La requête DOIT se terminer par une méthode de récupération (get, first, count, sum, etc.)\n"
        . "   - Si la question est ambiguë, privilégie ->get() pour retourner une collection\n"
        . "   - Utilise les relations définies dans le schéma fourni\n"
        . "   - Respecte les conventions de nommage Laravel (snake_case pour les colonnes)\n"
        . "   - Pour les dates, privilégie Carbon ou les helpers Laravel (now(), today())\n\n"

        . "=== QUESTION ===\n\n"
        . $prompt
        . "\n\n=== RÉPONSE (une seule ligne de code Eloquent) ===\n";

        // Étape 2: Générer le code Eloquent via l'API IA
        $generationResult = $this->generateContent($fullPrompt, [
            'temperature' => 0.5,
            'maxOutputTokens' => 4096, // Increased token limit
        ]);

        if (!$generationResult['success']) {
            return $generationResult;
        }

        $eloquentCode = $generationResult['data'];

        // Étape 3: Nettoyer et valider le code généré
        $eloquentCode = $this->cleanEloquentCode($eloquentCode);

        if (!$this->isQuerySafe($eloquentCode)) {
            return [
                'success' => false,
                'data' => null,
                'error' => 'La requête générée est considérée comme non sécurisée et ne peut pas être exécutée. Code: ' . $eloquentCode
            ];
        }

        // Étape 4: Exécuter le code et gérer les résultats
        try {
            Log::info('Before eval', ['code' => $eloquentCode]);
            $result = (function () use ($eloquentCode) {
                return eval('return ' . $eloquentCode);
            })();
            Log::info('After eval', ['result_type' => gettype($result)]);

            // Gérer la sérialisation des modèles pour éviter les fuites de données
            if ($result instanceof \Illuminate\Support\Collection) {
                $data = $result->toArray();
            } elseif ($result instanceof \Illuminate\Database\Eloquent\Model) {
                $data = $result->toArray();
            } else {
                $data = $result;
            }

            // NEW: Filter out created_at and updated_at
            if (is_array($data)) {
                $data = collect($data)->map(function ($item) {
                    if (is_array($item)) {
                        unset($item['created_at']);
                        unset($item['updated_at']);
                    }
                    return $item;
                })->toArray();
            }
            // If it's a single model (not an array of models)
            elseif (is_object($data) && method_exists($data, 'toArray')) {
                $data = $data->toArray();
                unset($data['created_at']);
                unset($data['updated_at']);
            }
            // End NEW filtering

            // NEW STEP: Send the data back to the AI for human-readable formatting
            Log::info('Before json_encode', ['data_type' => gettype($data), 'data_size' => count($data)]);
            $formattedData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            Log::info('After json_encode', ['formatted_data_length' => strlen($formattedData), 'json_encode_result' => (is_string($formattedData) ? 'success' : 'failure')]);

            // Truncate data if it's too large for the AI prompt
            $maxDataLength = 3072; // Reduced for more aggressive truncation
            if (strlen($formattedData) > $maxDataLength) {
                $formattedData = substr($formattedData, 0, $maxDataLength) . "\n... (données tronquées pour la concision de l'IA)";
            }

            $humanReadablePrompt ="En réponse à \"{$prompt}\", résume les données suivantes de façon claire et concise.
            Présente les informations essentielles sous une forme naturelle et lisible par un humain,
            sans entrer dans les détails techniques ni adopter un ton trop narratif.
            L’objectif est de fournir une réponse synthétique mais suffisamment descriptive pour bien comprendre la situation.
            Données :
            {$formattedData}";

            Log::info('Before second generateContent call', ['human_readable_prompt_length' => strlen($humanReadablePrompt)]);
            $humanReadableResult = $this->generateContent($humanReadablePrompt, [
                'temperature' => 0.5, // A bit more creative for formatting
                'maxOutputTokens' => 4096, // Increased to max for formatting
            ]);
            Log::info('After second generateContent call', ['success' => $humanReadableResult['success']]);

            if ($humanReadableResult['success']) {
                return [
                    'success' => true,
                    'data' => [
                        'summary' => $humanReadableResult['data'],
                        'rawData' => $data // The raw array from the database
                    ],
                    'error' => null
                ];
            } else {
                // If AI fails to format, return raw data with a warning
                Log::warning('AI failed to format query result', ['error' => $humanReadableResult['error'], 'raw_data' => $data]);
                $rawJson = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                return [
                    'success' => true,
                    'data' => [
                        'summary' => "L'IA n'a pas pu formater la réponse. Voici les données brutes :\n" . $rawJson,
                        'rawData' => $data
                    ],
                    'error' => null
                ];
            }

        } catch (\Throwable $e) {
            Log::error('Error executing AI-generated Eloquent query', [
                'error' => $e->getMessage(),
                'code' => $eloquentCode
            ]);
            return [
                'success' => false,
                'data' => null,
                'error' => 'Erreur lors de l\'exécution de la requête : ' . $e->getMessage()
            ];
        }
    }

    private function getDatabaseSchema(): string
    {
        return Cache::remember('database_schema_for_ai', 3600, function () {
            $schemaDescription = "/*\n";

            $tables = \Illuminate\Support\Facades\DB::select('SHOW TABLES');
            $tableKey = 'Tables_in_' . env('DB_DATABASE');

            foreach ($tables as $table) {
                $tableName = $table->$tableKey;

                if (in_array($tableName, [
                    'migrations', 'failed_jobs', 'password_reset_tokens', 'cache', 'cache_locks', 'jobs', 'sessions', 'ai_request_logs',
                ])) continue;

                $columns = \Illuminate\Support\Facades\DB::select("DESCRIBE `{$tableName}`");

                $schemaDescription .= "Table: {$tableName}\n";
                foreach ($columns as $column) {
                    if (in_array($column->Field, ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])) {
                        continue;
                    }
                    $schemaDescription .= "  - {$column->Field} ({$column->Type})\n";
                }

                // Ajout des relations
                $relations = $this->getRelationshipsForTable($tableName);
                if (!empty($relations)) {
                    $schemaDescription .= "  Relationships:\n";
                    foreach ($relations as $relation) {
                        $schemaDescription .= "    - {$relation}\n";
                    }
                }

                $schemaDescription .= "\n";
            }

            $schemaDescription .= "*/\n";

            return $schemaDescription;
        });
    }

    /**
     * Retourne les relations pour une table donnée.
     * C'est une représentation simplifiée, à adapter selon vos modèles Eloquent.
     */
    private function getRelationshipsForTable(string $tableName): array
    {
        $relations = [
            'collectes' => [
                'collecteur (belongsTo App\Models\Collecteur, foreign_key: collecteur_id)',
                'membre (belongsTo App\Models\Membre, foreign_key: membre_id)',
                'seance (belongsTo App\Models\Seance, foreign_key: seance_id)',
                'user (belongsTo App\Models\User, foreign_key: user_id)',
                'adhesion (belongsTo App\Models\Adhesion, foreign_key: adhesion_id)',
            ],
            'collecteurs' => [
                'collectes (hasMany App\Models\Collecte)',
                'user (belongsTo App\Models\User, foreign_key: user_id)',
                'collecteurProgs (hasMany App\Models\CollecteurProg)',
            ],
            'membres' => [
                'adhesions (hasMany App\Models\Adhesion)',
                'collectes (hasMany App\Models\Collecte)',
                'restitutions (hasMany App\Models\Restitution)',
                'user (belongsTo App\Models\User)',
                'type (belongsTo App\Models\Type)',
                'tuteur (belongsTo App\Models\Membre, foreign_key: tuteur, local_key: matricule)',
            ],
            'cycles' => [
                'seances (hasMany App\Models\Seance)',
                'adhesions (hasMany App\Models\Adhesion)',
                'user (belongsTo App\Models\User)',
            ],
            'seances' => [
                'cycle (belongsTo App\Models\Cycle, foreign_key: cycle_id)',
                'collectes (hasMany App\Models\Collecte)',
                'user (belongsTo App\Models\User)',
                'collecteurProgs (hasMany App\Models\CollecteurProg)',
            ],
            'adhesions' => [
                'membre (belongsTo App\Models\Membre, foreign_key: membre_id)',
                'cycle (belongsTo App\Models\Cycle, foreign_key: cycle_id)',
                'collectes (hasMany App\Models\Collecte)',
                'restitutions (hasMany App\Models\Restitution)',
                'type (belongsTo App\Models\Type)',
                'user (belongsTo App\Models\User)',
            ],
            'users' => [
                'membres (belongsToMany App\Models\Membre)',
                'roles (belongsToMany App\Models\Role)',
                'cycles (belongsToMany App\Models\Cycle)',
                'adhesions (hasMany App\Models\Adhesion)',
                'restitutions (hasMany App\Models\Restitution)',
                'collectes (hasMany App\Models\Collecte)',
                'collecteurs (hasMany App\Models\Collecteur)',
                'collecteurProgs (hasMany App\Models\CollecteurProg)',
            ],
            'roles' => [
                'users (belongsToMany App\Models\User)',
                'permissions (belongsToMany App\Models\Permission)',
                'roleUsers (hasMany App\Models\RoleUser)',
                'permissionRoles (hasMany App\Models\PermissionRole)',
            ],
            'permissions' => [
                'roles (belongsToMany App\Models\Role)',
                'permissionRoles (hasMany App\Models\PermissionRole)',
            ],
            'permission_roles' => [
                'permission (belongsTo App\Models\Permission)',
                'role (belongsTo App\Models\Role)',
            ],
            'role_users' => [
                'user (belongsTo App\Models\User)',
                'role (belongsTo App\Models\Role)',
            ],
            'restitutions' => [
                'adhesion (belongsTo App\Models\Adhesion)',
                'user (belongsTo App\Models\User)',
                'membre (belongsTo App\Models\Membre)',
            ],
            'types' => [
                'adhesions (hasMany App\Models\Adhesion)',
                'collecteurProgs (hasMany App\Models\CollecteurProg)',
                'membres (hasMany App\Models\Membre)',
            ],
            'action_logs' => [
                'user (belongsTo App\Models\User)',
            ],
            'ai_request_logs' => [
                'user (belongsTo App\Models\User)',
            ],
            'collecteur_progs' => [
                'collecteur (belongsTo App\Models\Collecteur)',
                'type (belongsTo App\Models\Type)',
                'cycle (belongsTo App\Models\Cycle)',
                'user (belongsTo App\Models\User)',
            ],
        ];

        return $relations[$tableName] ?? [];
    }

    /**
     * Reformats raw data into a detailed, human-readable narrative.
     */
    public function formatAsDetailedNarrative(array $data, string $originalPrompt): array
    {
        $formattedData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        // Truncate data if it's too large for the AI prompt
        $maxDataLength = 3072;
        if (strlen($formattedData) > $maxDataLength) {
            $formattedData = substr($formattedData, 0, $maxDataLength) . "\n... (données tronquées pour la concision de l'IA)";
        }

        // The original, verbose prompt for formatting
        $humanReadablePrompt = "En réponse à \"{$originalPrompt}\" ou en te basant sur la question initiale \"{$originalPrompt}\",voici les données extraites de la base de données, présentées de manière conversationnelle et facile à comprendre pour un humain. Évite les tableaux bruts et les listes techniques. Résume l'information de manière narrative.\n\nDonnées:\n" . $formattedData;

        $humanReadableResult = $this->generateContent($humanReadablePrompt, [
            'temperature' => 0.5,
            'maxOutputTokens' => 4096,
        ]);

        if ($humanReadableResult['success']) {
            return ['success' => true, 'data' => $humanReadableResult['data'], 'error' => null];
        } else {
            // If AI fails to format, return raw data with a warning
            Log::warning('AI failed to format query result for details', ['error' => $humanReadableResult['error'], 'raw_data' => $data]);
            return ['success' => false, 'data' => null, 'error' => $humanReadableResult['error']];
        }
    }
}
