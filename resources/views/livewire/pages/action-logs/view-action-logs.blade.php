<div>
    @include('layouts.partials.contentHeader', ['title' => 'Consultation des Logs d\'Action'])
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Liste des Logs d\'Action</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th class="text-center">ID</th>
                                            <th class="text-center">Nom d'utilisateur</th>
                                            <th class="text-center">Action</th>
                                            <th class="text-center">Description</th>
                                            <th class="text-center">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($actionLogs as $log)
                                            <tr>
                                                <td>{{ $log->id }}</td>
                                                <td>{{ $log->username }}</td>
                                                <td>
                                                    @php
                                                        $actionText = $log->action;
                                                        $badgeClass = 'badge-secondary'; // Default
                                                        switch ($log->action) {
                                                            case 'LOGIN_SUCCESS':
                                                                $actionText = 'Connexion réussie';
                                                                $badgeClass = 'badge-success';
                                                                break;
                                                            case 'LOGIN_FAILED':
                                                                $actionText = 'Connexion échouée';
                                                                $badgeClass = 'badge-danger';
                                                                break;
                                                            case 'MODEL_CREATED':
                                                                $actionText = 'Modèle créé';
                                                                $badgeClass = 'badge-primary';
                                                                break;
                                                            case 'MODEL_UPDATED':
                                                                $actionText = 'Modèle mis à jour';
                                                                $badgeClass = 'badge-info';
                                                                break;
                                                            case 'MODEL_DELETED':
                                                                $actionText = 'Modèle supprimé';
                                                                $badgeClass = 'badge-danger';
                                                                break;
                                                            // Add more cases as needed
                                                        }
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }}">{{ $actionText }}</span>
                                                </td>
                                                <td>
                                                    @if (Str::startsWith($log->action, 'MODEL_')) {{-- Check if action is model-related --}}
                                                        @php
                                                            $decodedDescription = json_decode($log->description, true);
                                                        @endphp
                                                        @if (json_last_error() === JSON_ERROR_NONE && is_array($decodedDescription))
                                                            <pre style="white-space: pre-wrap; word-wrap: break-word; max-height: 150px; overflow-y: auto; background-color: #f8f9fa; padding: 5px; border-radius: 3px;">{{ json_encode($decodedDescription, JSON_PRETTY_PRINT) }}</pre>
                                                        @else
                                                            {{ $log->description }} {{-- Fallback if model action but not valid JSON --}}
                                                        @endif
                                                    @else
                                                        {{ $log->description }}
                                                    @endif
                                                </td>
                                                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Aucun log d'action trouvé.</td>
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
</div>

@push('scripts')
<script>
    $(function () {
        // Check if DataTable is already initialized
        if ($.fn.DataTable.isDataTable('#example1')) {
            $('#example1').DataTable().destroy();
        }

        $("#example1").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>
@endpush
