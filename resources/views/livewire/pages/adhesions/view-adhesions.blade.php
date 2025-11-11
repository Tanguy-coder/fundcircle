<div>
    @include('layouts.partials.contentHeader', ['title' => 'Liste des Adhésions'])

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-xs rounded-xl border-primary card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Toutes les adhésions</h3>
                            <div class="card-tools">
                                @can('GENERATE_RELEVE_COTISATION')
                                    <button type="button" class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#releveCotisationModal">
                                        <i class="fas fa-file-alt mr-1"></i> Relevé
                                    </button>
                                @endcan
                                @can('INSERT_ADHESIONS')
                                    <a href="{{ route('adhesions.create') }}" class="btn btn-primary btn-sm" wire:navigate>
                                        <i class="fas fa-plus-circle mr-1"></i> Ajouter
                                    </a>
                                @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover table-sm datatable">
                                    <thead>
                                        <tr>
                                            <th>Mle</th>
                                            <th>Membre</th>
                                            <th>Ministère</th>
                                            <th>Cycle</th>
                                            <th>Ministère</th>
                                            <th>Budget</th>
                                            <th>Mise</th>
                                            <th>Objectif</th>
                                            <th class="text-right">Montant Cotisé</th>
                                            <th class="text-right">Cumul Retraits</th>
                                            <th class="text-right">Reste</th>
                                            <th class="text-center">Date Adhésion</th>
                                            <th class="text-center">Statut</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($adhesions as $adhesion)
                                            <tr>
                                                <td>{{ $adhesion->membre->matricule }}</td>
                                                <td>{{ $adhesion->membre->nom }} {{ $adhesion->membre->prenom }}</td>
                                                <td>{{ $adhesion->type->libelle }}
                                                <td>{{ $adhesion->cycle->libelle }}</td>
                                                <td>{{ $adhesion->type->libelle }}</td>
                                                <td>{{ number_format($adhesion->budjet ?? 0, 0, ',', ' ') }}</td>
                                                <td>{{ number_format($adhesion->mise ?? 0, 0, ',', ' ') }}</td>
                                                <td>{{ $adhesion->objectif }}</td>
                                                <td class="text-right">{{ number_format($adhesion->collectes_sum_montant ?? 0, 0, ',', ' ') }}</td>
                                                <td class="text-right">{{ number_format($adhesion->restitutions_sum_montant ?? 0, 0, ',', ' ') }}</td>
                                                <td class="text-right">{{ number_format(($adhesion->collectes_sum_montant ?? 0) - ($adhesion->restitutions_sum_montant ?? 0), 0, ',', ' ') }}</td>
                                                <td class="text-center">{{ \Carbon\Carbon::parse($adhesion->date_adhesion)->format('d/m/Y') }}</td>
                                                <td class="text-center">
                                                    @if($adhesion->is_active)
                                                        <span class="badge badge-success">Actif</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactif</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @can('UPDATE_ADHESIONS')
                                                        <a href="{{ route('adhesions.edit', ['id' => $adhesion->id]) }}" class="btn btn-warning btn-sm" wire:navigate><i class="fas fa-edit"></i></a>
                                                    @endcan
                                                    @can('DELETE_ADHESIONS')
                                                        <button class="btn btn-danger btn-sm" wire:click="confirmDelete({{ $adhesion->id }})"><i class="fas fa-trash"></i></button>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="14" class="text-center">Aucune adhésion trouvée.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @include('layouts.partials.confirmation-modal', [
                                'title' => 'Suppression d’une Adhésion',
                                'message' => $confirmMessage,
                                'confirmAction' => 'deleteConfirmed'
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Releve Cotisation Modal -->
    <div class="modal fade" id="releveCotisationModal" tabindex="-1" role="dialog" aria-labelledby="releveCotisationModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="releveCotisationModalLabel">Générer Relevé de Cotisation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="cycle_id_releve">Cycle</label>
                        <select id="cycle_id_releve" class="form-control select2bs4" style="width: 100%;">
                            <option value="">Choisir un cycle</option>
                            @foreach($cycles as $cycle)
                                <option value="{{ $cycle->id }}">{{ $cycle->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="membre_id_releve">Membre (Optionnel)</label>
                        <select id="membre_id_releve" class="form-control select2bs4" style="width: 100%;">
                            <option value="">Tous les membres</option>
                            @foreach($membres_releve as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" id="generateReleveBtn">Générer PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Inspiré de store-restitutions.blade.php pour une meilleure intégration de Select2
    function initSelect2(elementId, propertyName) {
        const element = $('#' + elementId);
        try {
            if (element.data('select2')) {
                element.select2('destroy');
                console.log(`Select2 instance for ${elementId} destroyed.`);
            }
            element.select2({
                theme: 'bootstrap4',
                dropdownParent: $('#releveCotisationModal') // Important pour le focus dans une modale
            }).on('change', function() {
                console.log(`Change event fired for ${elementId}. Value: ${$(this).val()}`);
                // Communiquer la valeur sélectionnée à Livewire
                if (propertyName) {
                    try {
                        @this.set(propertyName, $(this).val());
                        console.log(`Livewire property ${propertyName} set to ${$(this).val()}`);
                    } catch (e) {
                        console.error(`Error setting Livewire property ${propertyName}:`, e);
                    }
                }
            });
            console.log(`Select2 initialized for ${elementId}.`);
        } catch (e) {
            console.error(`Error initializing Select2 for ${elementId}:`, e);
        }
    }

    // Initialiser sur la modale est montrée
    $('#releveCotisationModal').on('shown.bs.modal', function() {
        console.log('Modal shown. Initializing Select2 for cycle and member.');
        initSelect2('cycle_id_releve', 'cycle_id_releve');
        initSelect2('membre_id_releve', null); // Le membre_id n'est pas lié à une propriété live
    });

    document.addEventListener('livewire:init', () => {
        console.log('Livewire initialized event fired.');
        // Ré-initialiser après les mises à jour de Livewire pour garder Select2 fonctionnel
        Livewire.hook('morph.updated', () => {
            console.log('Livewire morph.updated hook fired. Re-initializing Select2.');
            initSelect2('cycle_id_releve', 'cycle_id_releve');
            initSelect2('membre_id_releve', null);
        });

        // Gérer la soumission du formulaire de génération de PDF
        $('#generateReleveBtn').on('click', function() {
            console.log('Generate PDF button clicked.');
            var cycleId = $('#cycle_id_releve').val();
            var membreId = $('#membre_id_releve').val();

            console.log('Cycle ID:', cycleId, 'Member ID:', membreId);

            if (cycleId) {
                try {
                    var form = document.createElement('form');
                    form.method = 'GET';
                    form.action = '{{ route('adhesions.releve-pdf') }}';
                    form.target = '_blank';

                    var cycleInput = document.createElement('input');
                    cycleInput.type = 'hidden';
                    cycleInput.name = 'cycle_id';
                    cycleInput.value = cycleId;
                    form.appendChild(cycleInput);

                    if (membreId) {
                        var membreInput = document.createElement('input');
                        membreInput.type = 'hidden';
                        membreInput.name = 'membre_id';
                        membreInput.value = membreId;
                        form.appendChild(membreInput);
                    }

                    document.body.appendChild(form);
                    form.submit();
                    document.body.removeChild(form);
                    console.log('PDF form submitted successfully.');

                    $('#releveCotisationModal').modal('hide');
                } catch (e) {
                    console.error('Error submitting PDF form:', e);
                    alert('Une erreur est survenue lors de la génération du PDF.');
                }
            } else {
                alert('Veuillez sélectionner un cycle.');
            }
        });

        // Vider les champs quand la modale est fermée
        $('#releveCotisationModal').on('hidden.bs.modal', function () {
            console.log('Modal hidden. Resetting Livewire properties and Select2.');
            try {
                @this.set('cycle_id_releve', null);
                @this.set('membres_releve', []);
                $('#cycle_id_releve').val(null).trigger('change');
                $('#membre_id_releve').val(null).trigger('change');
            } catch (e) {
                console.error('Error resetting modal fields on hide:', e);
            }
        });
    });
</script>
@endpush
