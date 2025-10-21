<div>
    @include('layouts.partials.contentHeader', ['title' => $pageTitle])

    <div class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline rounded-xl col-12">
                <div class="card-header">
                    <h3 class="card-title">{{ $collecteInstance ? 'Modifier la Collecte' : 'Nouvelle Collecte' }}</h3>
                </div>
                @can('INSERT_COLLECTES')
                <form wire:submit.prevent="save">
                    <div class="card-body">
                        @if (session('alert-danger'))
                        <div class="alert alert-danger alert-dismissible fade show animated slideInRight text-center animate__animated animate__fadeInUp" role="alert">
                            <i class="fas fa-times-circle mr-2"></i> <strong class="text-center">{!! session('alert-danger') !!}</strong>
                            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="seance_id">Séance <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('seance_id') is-invalid @enderror" id="seance_id" wire:model.live="seance_id" @if($collecteInstance) disabled @endif>
                                        <option value="">Choisir une séance</option>
                                        @foreach($seances as $seance)
                                            <option value="{{ $seance->id }}">{{ date('d/m/Y', strtotime($seance->date)) }} ({{ $seance->cycle->libelle }})</option>
                                        @endforeach
                                    </select>
                                    @error('seance_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="type_id">Ministère <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('type_id') is-invalid @enderror" id="type_id" wire:model.live="type_id" @if($collecteInstance) disabled @endif>
                                        <option value="">Choisir un ministère</option>
                                        @foreach($types as $type)
                                            <option value="{{ $type->id }}">{{ $type->libelle }}</option>
                                        @endforeach
                                    </select>
                                    @error('type_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="collecteur_id">Collecteur <span class="text-danger">*</span></label>
                                    <select class="form-control @error('collecteur_id') is-invalid @enderror" id="collecteur_id" wire:model.live="collecteur_id" required @if($collecteInstance) disabled @endif>
                                        <option value="">Choisir un collecteur</option>
                                        @foreach($collectors as $collector)
                                            <option value="{{ $collector->id }}">{{ $collector->nom }} {{ $collector->prenom }}</option>
                                        @endforeach
                                    </select>
                                    @error('collecteur_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        @if(($seance_id && $type_id && $collecteur_id) || $collecteInstance)
                            <hr>
                            @if(!$collecteInstance)
                            <div class="row mb-3">
                                <div class="col-md-6 offset-md-6">
                                    <input type="text" class="form-control" placeholder="Rechercher par matricule, nom, prénom..." wire:model.live="search">
                                </div>
                            </div>
                            @endif
                            <h5>{{ $collecteInstance ? 'Adhérent concerné' : 'Adhérents à collecter' }}</h5>
                            @error('amounts') <div class="alert alert-danger text-center animate__animated animate__fadeInUp">{{ $message }}</div> @enderror
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Mlle</th>
                                        <th>Membre</th>
                                        <th>Ministère</th>
                                        <th>Mise</th>
                                        <th>Montant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($adhesions as $adhesion)
                                        <tr>
                                            <td>{{ $adhesion->membre->matricule }}</td>
                                            <td>{{ $adhesion->membre->nom }} {{ $adhesion->membre->prenom }}</td>
                                            <th>{{ $adhesion->type->libelle }}</th>
                                            <th>{{ $adhesion->mise ?? 'Aucune' }}</th>
                                            <td>
                                                <input type="text" class="form-control amount-input" wire:model.defer="amounts.{{ $adhesion->id }}">
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Aucun adhérent à afficher pour le moment.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        @endif
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
                @else
                <div class="card-body">
                    <div class="alert alert-warning">
                        Vous n'avez pas la permission d'accéder à ce formulaire.
                    </div>
                </div>
                @endcan
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function () {
        // Initialize Select2 Elements
        $('#seance_id').select2({
            theme: 'bootstrap4'
        }).on('change', function () {
            @this.set('seance_id', $(this).val());
        });

        $('#type_id').select2({
            theme: 'bootstrap4'
        }).on('change', function () {
            @this.set('type_id', $(this).val());
        });

        $('#collecteur_id').select2({
            theme: 'bootstrap4'
        }).on('change', function () {
            @this.set('collecteur_id', $(this).val());
        });
    });

    function formatAmountInputs() {
        document.querySelectorAll('.amount-input').forEach(function (input) {
            // Prevent adding listeners twice
            if (input.dataset.formatted) {
                return;
            }
            input.dataset.formatted = true;

            input.addEventListener('keyup', function (e) {
                let value = e.target.value.replace(/\s/g, ''); // remove spaces
                if (!isNaN(value) && value.length > 0) {
                    let formattedValue = Number(value).toLocaleString('fr-FR');
                    e.target.value = formattedValue;
                }
            });
        });
    }

    document.addEventListener('livewire:init', () => {
        formatAmountInputs();

        Livewire.hook('morph.updated', ({ el, component }) => {
            formatAmountInputs();
            // Re-initialize Select2 after Livewire updates the DOM
            $('#seance_id').select2({ theme: 'bootstrap4' });
            $('#type_id').select2({ theme: 'bootstrap4' });
            $('#collecteur_id').select2({ theme: 'bootstrap4' });
        });
    });
</script>
@endpush
