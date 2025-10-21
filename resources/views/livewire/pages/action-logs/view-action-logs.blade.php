<div>
    @include('layouts.partials.contentHeader', ['title' => 'Consultation des Logs d\'Action'])
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Liste des Logs d'Action</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover datatable">
                                    <thead>
                                        <tr>
                                            <th class="text-center">ID</th>
                                            <th class="text-center">Nom d'utilisateur</th>
                                            <th class="text-center">Action</th>
                                            <th class="text-center">Description</th>
                                            <th class="text-center">Date</th>
                                            <th class="text-center">Détails</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($actionLogs as $log)
                                            <tr>
                                                <td>{{ $log->id }}</td>
                                                <td>{{ $log->username }}</td>
                                                <td>
                                                    <span class="badge {{ $log->badge_class }}">{{ $log->action_text }}</span>
                                                </td>
                                                <td>
                                                    {{ Str::limit($log->description, 150) }}
                                                </td>
                                                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                                <td class="text-center">
                                                    <a href="#" class="text-info btn-view-log"
                                                       data-id="{{ $log->id }}"
                                                       data-action="{{ $log->action ?? '' }}"
                                                       data-action-text="{{ $log->action_text }}"
                                                       data-username="{{ $log->username }}"
                                                       data-created-at="{{ $log->created_at->toIso8601String() }}"
                                                       data-description="{{ htmlspecialchars($log->description, ENT_QUOTES, 'UTF-8') }}"
                                                       data-badge-class="{{ $log->badge_class }}">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">Aucun log d'action trouvé.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="detailsModalLabel">
                        <i class="fas fa-info-circle mr-2"></i>Détails du Log d'Action
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong><i class="fas fa-tag mr-2 text-primary"></i>Action:</strong><br>
                                <span id="modalAction" class="badge badge-lg mt-1"></span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong><i class="fas fa-user mr-2 text-info"></i>Auteur:</strong><br>
                                <span id="modalAuthor" class="text-muted"></span>
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong><i class="fas fa-clock mr-2 text-warning"></i>Date & Heure:</strong><br>
                                <span id="modalDateTime" class="text-muted"></span>
                            </p>
                        </div>
                        <div class="col-md-6" id="modalModelContainer" style="display: none;">
                            <p class="mb-2">
                                <strong><i class="fas fa-database mr-2 text-success"></i>Modèle:</strong><br>
                                <span id="modalModel" class="text-muted"></span>
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-2">
                        <strong><i class="fas fa-file-alt mr-2 text-secondary"></i>Détails de la Description:</strong>
                    </div>
                    <div class="bg-light p-3 rounded">
                        <pre><code id="modalDescriptionContent" style="white-space: pre-wrap; word-break: break-word; max-height: 400px; overflow-y: auto;"></code></pre>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function() {
        // Handle modal open with data attributes
        $(document).on('click', '.btn-view-log', function(e) {
            e.preventDefault();

            var button = $(this);
            var modal = $('#detailsModal');

            // Get data from attributes
            var logId = button.data('id');
            var action = button.data('action') || '';
            var actionText = button.data('action-text') || '';
            var username = button.data('username') || '';
            var createdAt = button.data('created-at') || '';
            var description = button.data('description') || '';
            var badgeClass = button.data('badge-class') || 'badge-secondary';

            // Populate modal header info
            modal.find('#modalAction').text(actionText).removeClass().addClass('badge badge-lg mt-1 ' + badgeClass);
            modal.find('#modalAuthor').text(username);

            // Format date
            if (createdAt) {
                try {
                    var date = new Date(createdAt);
                    modal.find('#modalDateTime').text(date.toLocaleString('fr-FR', {
                        year: 'numeric',
                        month: '2-digit',
                        day: '2-digit',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    }));
                } catch (e) {
                    modal.find('#modalDateTime').text(createdAt);
                }
            }

            // Extract and display model name if action starts with 'MODEL-'
            var modelName = '';
            if (action && action.startsWith('MODEL-')) {
                var parts = action.split('_');
                if (parts.length > 0) {
                    modelName = parts[0].substring(6); // Remove 'MODEL-' prefix
                }
                modal.find('#modalModel').text(modelName);
                modal.find('#modalModelContainer').show();
            } else {
                modal.find('#modalModelContainer').hide();
            }

            // Handle description content
            var content = '';
            if (description) {
                // Decode HTML entities
                var decodedDescription = $('<textarea/>').html(description).text();

                try {
                    // Try to parse as JSON for pretty printing
                    var jsonObj = JSON.parse(decodedDescription);
                    content = JSON.stringify(jsonObj, null, 2);
                } catch (e) {
                    // If not valid JSON, display the decoded text
                    content = decodedDescription;
                }
            } else {
                content = 'Aucune description disponible';
            }

            modal.find('#modalDescriptionContent').text(content);

            // Show modal
            modal.modal('show');
        });
    });
</script>
@endpush
