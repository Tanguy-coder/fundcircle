<div>
    @include('layouts.partials.contentHeader', ['title' => 'Vérification des Collectes'])

    <div class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline rounded-xl col-12">
                <div class="card-header">
                    <h3 class="card-title">Vérification des Collectes</h3>
                </div>
                @can('INSERT_COLLECTES')
                <form wire:submit.prevent="save">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="seance_id">Séance <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('seance_id') is-invalid @enderror" id="seance_id" wire:model.live="seance_id">
                                        <option value="">Choisir une séance</option>
                                        @foreach($seances as $seance)
                                            <option value="{{ $seance->id }}">{{ date('d/m/Y', strtotime($seance->date)) }} ({{ $seance->cycle->libelle }})</option>
                                        @endforeach
                                    </select>
                                    @error('seance_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type_id">Ministère <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('type_id') is-invalid @enderror" id="type_id" wire:model.live="type_id">
                                        <option value="">Choisir un ministère</option>
                                        @foreach($types as $type)
                                            <option value="{{ $type->id }}">{{ $type->libelle }}</option>
                                        @endforeach
                                    </select>
                                    @error('type_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        @if($seance_id && $type_id)
                            <hr>
                            <div class="row mb-3">
                                <div class="col-md-6 offset-md-6">
                                    <input type="text" class="form-control" placeholder="Rechercher par matricule, nom, prénom..." wire:model.live="search">
                                </div>
                            </div>
                            <h5>Membres ayant cotisé</h5>
                            @error('amounts') <div class="alert alert-danger text-center animate__animated animate__fadeInUp">{{ $message }}</div> @enderror
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Mlle</th>
                                        <th>Membre</th>
                                        <th>Collecteur</th>
                                        <th>Montant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($collectes as $collecte)
                                        <tr wire:key="collecte-{{ $collecte->id }}">
                                            <td>{{ $collecte->adhesion->membre->matricule }}</td>
                                            <td>{{ $collecte->adhesion->membre->nom }} {{ $collecte->adhesion->membre->prenom }}</td>
                                            <td>{{ $collecte->collecteur->nom }} {{ $collecte->collecteur->prenom }}</td>
                                            <td wire:click="enableField({{ $collecte->id }})" style="cursor: pointer; min-width: 150px;" title="Cliquer sur le montant pour editer">
                                                @if(!empty($enabledFields[$collecte->id]))
                                                    <input type="text"
                                                           id="amount-input-{{ $collecte->id }}"
                                                           class="form-control amount-input"
                                                           wire:model.defer="amounts.{{ $collecte->id }}"
                                                           wire:keydown.enter="save">
                                                @else
                                                    <span class="p-2">{{ $amounts[$collecte->id] ?? '0' }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Aucune collecte à afficher pour le moment.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        @endif
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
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
    });

    document.addEventListener('livewire:init', () => {
        Livewire.hook('morph.updated', ({ el, component }) => {
            $('#seance_id').select2({ theme: 'bootstrap4' });
            $('#type_id').select2({ theme: 'bootstrap4' });
        });

        Livewire.on('focus-input', (event) => {
            setTimeout(() => {
                let input = document.getElementById('amount-input-' + event.id);
                if (input) {
                    input.focus();
                }
            }, 50);
        });
    });
</script>
@endpush
