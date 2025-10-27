<div>
    @include('layouts.partials.contentHeader', ['title' => 'Requête IA'])

    <!-- Contenu principal -->
    <section class="content">
        <div class="container-fluid">

            <!-- Zone de conversation -->
            <div class="row">
                <div class="col-12">
                    <div class="card" style="height: calc(100vh - 250px); display: flex; flex-direction: column;">

                        <!-- Header avec statut -->
                        <div class="card-header border-0 bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0">
                                    <i class="fas fa-robot text-primary"></i>
                                    Assistant IA
                                </h3>
                                @if ($isOnline)
                                    <span class="badge badge-success">
                                        <i class="fas fa-circle" style="font-size: 8px;"></i> En ligne
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        <i class="fas fa-circle" style="font-size: 8px;"></i> Hors ligne
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Zone de messages (scrollable) -->
                        <div class="card-body" style="flex: 1; overflow-y: auto; background-color: #f8f9fa;" id="chatContainer">

                            @if (session()->has('error'))
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    {{ session('error') }}
                                </div>
                            @endif

                            <!-- Message de bienvenue si pas de conversation -->
                            @if ($viewMode !== 'response')
                                <div class="text-center py-5">
                                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Comment puis-je vous aider aujourd'hui ?</h5>
                                    <p class="text-muted small">Posez une question ou demandez une requête Système</p>
                                </div>
                            @endif

                            <!-- Affichage de la conversation -->
                            @if ($viewMode === 'response')
                                <!-- Message utilisateur -->
                                @if ($activePrompt)
                                    <div class="d-flex justify-content-end mb-3">
                                        <div class="message-bubble user-message" style="max-width: 70%; background-color: #007bff; color: white; padding: 12px 16px; border-radius: 18px 18px 4px 18px;">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div style="white-space: pre-wrap;">{{ $activePrompt }}</div>
                                                <div class="ml-2">
                                                    <button wire:click="editPrompt" class="btn btn-sm btn-link text-white p-0" style="text-decoration: none;" title="Modifier">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Message IA -->
                                <div class="d-flex justify-content-start mb-3">
                                    <div class="mr-2">
                                        <div class="avatar bg-gradient-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; flex-shrink: 0;">
                                            <i class="fas fa-robot"></i>
                                        </div>
                                    </div>
                                    <div class="message-bubble ai-message" style="max-width: 70%; background-color: white; padding: 12px 16px; border-radius: 18px 18px 18px 4px; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                                        @if ($isLoading)
                                            <div class="typing-indicator">
                                                <span></span>
                                                <span></span>
                                                <span></span>
                                            </div>
                                        @else
                                                                                <div
                                                                                    x-data="{ rawMarkdown: {{ json_encode($displayedResponse) }} }"
                                                                                    x-init="
                                                                                        let contentToParse = rawMarkdown.replace(/\\n/g, '\n'); // Unescape newlines
                                                                                        $el.innerHTML = window.marked ? window.marked.parse(contentToParse) : contentToParse;
                                                                                    "
                                                                                    class="markdown-content" id="aiResponse"
                                                                                ></div>                                        @endif
                                    </div>
                                </div>
                            @endif

                        </div>

                        <!-- Zone de saisie (fixe en bas) -->
                        <div class="card-footer border-0 bg-white pt-3">
                            <div class="input-group">
                                <textarea
                                    wire:model.live="prompt"
                                    class="form-control @error('prompt') is-invalid @enderror"
                                    id="prompt"
                                    rows="1"
                                    placeholder="{{ $isOnline ? 'Envoyez un message...' : 'Connexion Internet requise...' }}"
                                    style="resize: none; border-radius: 20px; padding: 12px 20px; border: 1px solid #dee2e6;"
                                    {{ !$isOnline ? 'disabled' : '' }}
                                    onkeydown="if(event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); document.getElementById('submitBtn').click(); }"
                                ></textarea>
                                @error('prompt')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div>
                                    @if (!$isOnline)
                                        <small class="text-danger">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Connexion Internet requise
                                        </small>
                                    @endif
                                </div>
                                <div>
                                     <button
                                         id="submitBtn"
                                        wire:click="executeQuery"
                                        wire:loading.attr="disabled"
                                        wire:loading.class="btn-loading"
                                        class="btn btn-primary rounded-pill px-4 ml-2"
                                        {{ !$isOnline || !$prompt ? 'disabled' : '' }}
                                    >
                                        <span wire:loading.remove wire:target="executeQuery">
                                            <i class="fas fa-database"></i> Exécuter
                                        </span>
                                        <span wire:loading wire:target="executeQuery">
                                            <i class="fas fa-spinner fa-spin"></i> Exécution...
                                        </span>
                                    </button>
                                    {{-- <button

                                        wire:click="submit"
                                        wire:loading.attr="disabled"
                                        wire:loading.class="btn-loading"
                                        class="btn btn-primary rounded-pill px-4"
                                        {{ !$isOnline || !$prompt ? 'disabled' : '' }}
                                    >
                                        <span wire:loading.remove wire:target="submit">
                                            <i class="fas fa-paper-plane"></i> Envoyer
                                        </span>
                                        <span wire:loading wire:target="submit">
                                            <i class="fas fa-spinner fa-spin"></i> Envoi...
                                        </span>
                                    </button> --}}

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Historique (collapsible) -->
            @if (!empty($history))
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card card-outline card-secondary collapsed-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-history"></i> Historique récent
                                </h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0" style="display: none;">
                                <ul class="list-group list-group-flush">
                                    @foreach ($history as $item)
                                        <li class="list-group-item d-flex justify-content-between align-items-center" style="cursor: pointer;" wire:click="reusePrompt('{{ addslashes(str_replace("[Query] ", "", $item->prompt)) }}')">
                                            <div class="d-flex align-items-center">
                                                <i class="far fa-comment-dots text-muted mr-2"></i>
                                                <span class="text-sm text-truncate" style="max-width: 600px;">
                                                    {{ str_replace("[Query] ", "", $item->prompt) }}
                                                </span>
                                            </div>
                                            <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </section>

    @push('styles')
        <style>
            .message-bubble {
                word-wrap: break-word;
            }

            /* Styles pour le contenu markdown */
            .markdown-content {
                font-size: 14px;
                line-height: 1.6;
                color: #333;
            }

            .markdown-content h1,
            .markdown-content h2,
            .markdown-content h3,
            .markdown-content h4,
            .markdown-content h5,
            .markdown-content h6 {
                margin-top: 1em;
                margin-bottom: 0.5em;
                font-weight: 600;
            }

            .markdown-content h1 { font-size: 1.8em; }
            .markdown-content h2 { font-size: 1.5em; }
            .markdown-content h3 { font-size: 1.3em; }

            .markdown-content p {
                margin-bottom: 1em;
            }

            .markdown-content p:last-child {
                margin-bottom: 0;
            }

            .markdown-content ul,
            .markdown-content ol {
                margin-left: 1.5em;
                margin-bottom: 1em;
            }

            .markdown-content li {
                margin-bottom: 0.5em;
            }

            .markdown-content code {
                background-color: #f4f4f4;
                padding: 2px 6px;
                border-radius: 3px;
                font-family: 'Courier New', monospace;
                font-size: 0.9em;
                color: #d63384;
            }

            .markdown-content pre {
                background-color: #f8f9fa;
                border: 1px solid #dee2e6;
                border-radius: 6px;
                padding: 12px;
                overflow-x: auto;
                margin-bottom: 1em;
            }

            .markdown-content pre code {
                background-color: transparent;
                padding: 0;
                color: #333;
                font-size: 0.85em;
            }

            .markdown-content blockquote {
                border-left: 4px solid #007bff;
                padding-left: 1em;
                margin-left: 0;
                color: #6c757d;
                font-style: italic;
            }

            .markdown-content strong {
                font-weight: 600;
            }

            .markdown-content em {
                font-style: italic;
            }

            .markdown-content a {
                color: #007bff;
                text-decoration: none;
            }

            .markdown-content a:hover {
                text-decoration: underline;
            }

            .markdown-content table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 1em;
            }

            .markdown-content table th,
            .markdown-content table td {
                border: 1px solid #dee2e6;
                padding: 8px;
                text-align: left;
            }

            .markdown-content table th {
                background-color: #f8f9fa;
                font-weight: 600;
            }

            .markdown-content hr {
                border: none;
                border-top: 1px solid #dee2e6;
                margin: 1.5em 0;
            }

            textarea:focus {
                outline: none;
                border-color: #007bff !important;
                box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25) !important;
            }

            /* Animation de typing indicator */
            .typing-indicator {
                display: flex;
                align-items: center;
                gap: 4px;
                padding: 8px 0;
            }

            .typing-indicator span {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background-color: #007bff;
                animation: typing 1.4s infinite;
            }

            .typing-indicator span:nth-child(2) {
                animation-delay: 0.2s;
            }

            .typing-indicator span:nth-child(3) {
                animation-delay: 0.4s;
            }

            @keyframes typing {
                0%, 60%, 100% {
                    opacity: 0.3;
                    transform: translateY(0);
                }
                30% {
                    opacity: 1;
                    transform: translateY(-8px);
                }
            }

            /* Style pour les boutons en chargement */
            .btn-loading {
                opacity: 0.7;
                cursor: not-allowed;
            }
        </style>
    @endpush

    @push('scripts')
        <!-- Marked.js pour le rendu Markdown -->
        <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
        <!-- DOMPurify pour la sanitisation HTML -->
        <script src="https://cdn.jsdelivr.net/npm/dompurify@3.0.5/dist/purify.min.js"></script>

        <script>
            // Configuration de marked.js
            if (typeof marked !== 'undefined') {
                marked.setOptions({
                    breaks: true,
                    gfm: true,
                    headerIds: false,
                    mangle: false
                });
            }

            // Fonction pour rendre le markdown
            function renderMarkdown() {
                const responseElement = document.getElementById('aiResponse');
                if (responseElement && typeof marked !== 'undefined') {
                    const rawContent = responseElement.textContent || responseElement.innerText;
                    let parsedHtml = marked.parse(rawContent);
                    responseElement.innerHTML = window.DOMPurify ? window.DOMPurify.sanitize(parsedHtml) : parsedHtml;
                }
            }

            // Détection du statut en ligne/hors ligne
            window.addEventListener('online', () => {
                @this.set('isOnline', true);
            });

            window.addEventListener('offline', () => {
                @this.set('isOnline', false);
            });

            // Auto-scroll vers le bas lors de nouvelles réponses
            Livewire.on('responseGenerated', () => {
                setTimeout(() => {
                    renderMarkdown();
                    const cardBody = document.getElementById('chatContainer');
                    if (cardBody) {
                        cardBody.scrollTop = cardBody.scrollHeight;
                    }
                }, 100);
            });

            // Rendre le markdown au chargement initial
            document.addEventListener('DOMContentLoaded', function() {
                renderMarkdown();

                // Ajuster la hauteur du textarea automatiquement
                const textarea = document.getElementById('prompt');
                if (textarea) {
                    textarea.addEventListener('input', function() {
                        this.style.height = 'auto';
                        this.style.height = Math.min(this.scrollHeight, 150) + 'px';
                    });
                }
            });

            // Rendre le markdown après chaque mise à jour Livewire
            document.addEventListener('livewire:update', function() {
                renderMarkdown();
            });
        </script>
    @endpush
</div>
