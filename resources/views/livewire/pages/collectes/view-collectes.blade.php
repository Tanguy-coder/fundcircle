<div>
    @include('layouts.partials.contentHeader', ['title' => 'Liste des Collectes'])

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Toutes les collectes</h3>
                            <div class="card-tools">
                                @can('GENERATE_FICHE_MENSUELLE')
                                    <button type="button" class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#monthlySheetModal">
                                        <i class="fas fa-print mr-1"></i> Fiche Mensuelle
                                    </button>
                                @endcan
                                @can('INSERT_COLLECTES')
                                    <a href="{{ route('collectes.verify') }}" class="btn btn-success btn-sm" wire:navigate>
                                        <i class="fas fa-check-circle mr-1"></i> Verifier
                                    </a>
                                    <a href="{{ route('collectes.create') }}" class="btn btn-primary btn-sm" wire:navigate>
                                        <i class="fas fa-plus-circle mr-1"></i> Ajouter
                                    </a>
                                @endcan
                            </div>                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover table-sm datatable">
                                    <thead>
                                        <tr>
                                            <th>Matricule</th>
                                            <th>Membre</th>
                                            <th>Ministère</th>
                                            <th>Collecteur</th>
                                            <th>Cycle</th>
                                            <th>Date Séance</th>
                                            <th class="text-center">Montant</th>
                                            <th class="text-center">Créé par</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($collectes as $collecte)
                                            <tr>
                                                <td>{{ $collecte->membre->matricule }}
                                                <td>{{ $collecte->membre->nom }} {{ $collecte->membre->prenom }}</td>
                                                <td>{{ $collecte->adhesion->type->libelle }}</td>
                                                <td>{{ $collecte->collecteur->nom }} {{ $collecte->collecteur->prenom }}</td>
                                                <td>{{ $collecte->seance->cycle->libelle}}</td>
                                                <td class="text-center">{{ date('d/m/Y', strtotime($collecte->seance->date))  }}</td>
                                                <td class="text-right">{{ number_format($collecte->montant, 0, ',', ' ') }}</td>
                                                <td class="text-center">{{ $collecte->user->username ?? 'N/A' }} le {{ date('d/m/Y à H:i', strtotime($collecte->created_at)) }}</td>
                                                <td class="text-center">
                                                    @can('UPDATE_COLLECTES')
                                                        <a href="{{ route('collectes.edit', ['id' => $collecte->id]) }}" class="btn btn-warning btn-sm" wire:navigate><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_COLLECTES')
                                                        <button class="btn btn-danger btn-sm" wire:click="confirmDelete({{ $collecte->id }})"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">Aucune collecte trouvée.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @include('layouts.partials.confirmation-modal', [
                                'title' => 'Suppression d’une Collecte',
                                'message' => $confirmMessage,
                                'confirmAction' => 'deleteConfirmed'
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Monthly Sheet Modal -->
    <div class="modal fade" id="monthlySheetModal" tabindex="-1" role="dialog" aria-labelledby="monthlySheetModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="monthlySheetModalLabel">Imprimer la Fiche de Collecte Mensuelle</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="monthlySheetForm">
                        <div class="form-group">
                            <label for="cycle_id_modal">Cycle</label>
                            <select id="cycle_id_modal" class="form-control select2bs4" required style="width: 100%;">
                                <option value="">Choisir un cycle</option>
                                @foreach($cycles as $cycle)
                                    <option value="{{ $cycle->id }}" data-start="{{ $cycle->date_debut }}" data-end="{{ $cycle->date_fin }}">{{ $cycle->libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="month_year_picker">Mois et Année</label>
                            <div class="input-group date" id="month_year_picker" data-target-input="nearest">
                                <input type="text" class="form-control datetimepicker-input" data-target="#month_year_picker" required/>
                                <div class="input-group-append" data-target="#month_year_picker" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="type_id_modal">Ministère (Type)</label>
                            <select id="type_id_modal" class="form-control select2bs4" required style="width: 100%;">
                                <option value="">Choisir un type</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}">{{ $type->libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" id="generateMonthlySheetBtn">Générer PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function() {
        // Initialize Tempus Dominus for month/year selection
        var monthYearPicker = $('#month_year_picker');
        monthYearPicker.datetimepicker({
            format: 'YYYY-MM',
            viewMode: 'months',
            locale: 'fr',
            useCurrent: false // Important: do not default to current date
        });
        // Initially disable the datepicker
        monthYearPicker.datetimepicker('disable');

        // Initialize select2 for the modal
        $('#monthlySheetModal').on('shown.bs.modal', function () {
            $('#cycle_id_modal').select2({
                theme: 'bootstrap4',
                dropdownParent: $('#monthlySheetModal')
            });
            $('#type_id_modal').select2({
                theme: 'bootstrap4',
                dropdownParent: $('#monthlySheetModal')
            });
        });

        // Link datepicker to cycle selection
        $('#cycle_id_modal').on('change', function() {
            var selectedOption = $(this).find(':selected');
            var startDate = selectedOption.data('start');
            var endDate = selectedOption.data('end');

            if (startDate && endDate) {
                monthYearPicker.datetimepicker('minDate', moment(startDate).startOf('month'));
                monthYearPicker.datetimepicker('maxDate', moment(endDate).endOf('month'));
                monthYearPicker.datetimepicker('enable');
            } else {
                monthYearPicker.datetimepicker('disable');
                monthYearPicker.datetimepicker('clear');
            }
        });

        // Clear fields when modal is closed or PDF is generated
        $('#monthlySheetModal').on('hidden.bs.modal', function () {
            monthYearPicker.datetimepicker('disable');
            monthYearPicker.datetimepicker('clear');
            $('#cycle_id_modal').val('').trigger('change');
            $('#type_id_modal').val('').trigger('change');
        });

        // Handle modal form submission
        $('#generateMonthlySheetBtn').on('click', function() {
            var cycleId = $('#cycle_id_modal').val();
            var monthYear = monthYearPicker.find('input').val();
            var typeId = $('#type_id_modal').val();

            if (cycleId && monthYear && typeId) {
                var url = "{{ route('collectes.monthly-sheet-pdf') }}?cycle_id=" + cycleId + "&month_year=" + monthYear + "&type_id=" + typeId;
                window.open(url, '_blank');
                $('#monthlySheetModal').modal('hide');
            } else {
                alert('Veuillez sélectionner un cycle, un mois/année et un type.');
            }
        });
    });
</script>
@endpush
