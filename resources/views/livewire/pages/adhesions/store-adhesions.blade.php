
<div>
    @include('layouts.partials.contentHeader', ['title' => $isEditMode ? 'Modifier l\'Adhésion' : ($isMassAdhesionMode ? 'Adhésion de Masse' : 'Ajouter une Adhésion')])

    <div class="content">
        <div class="container-fluid row">
            <div class="card card-primary card-outline rounded-xl col-12">
                <div class="card-header">
                    <h3 class="card-title">{{ $isEditMode ? 'Modifier l\'Adhésion' : ($isMassAdhesionMode ? 'Nouvelle Adhésion de Masse' : 'Créer une nouvelle Adhésion') }}</h3>
                </div>
                @can($isEditMode ? 'UPDATE_ADHESIONS' : 'INSERT_ADHESIONS')
                <form wire:submit.prevent="store">
                    <div class="card-body">
                        @if (session('alert-danger'))
                        <div class="alert alert-danger alert-dismissible fade show animated slideInRight text-center animate__animated animate__fadeInUp" role="alert">
                            <i class="fas fa-times-circle mr-2"></i> <strong class="text-center">{!! session('alert-danger') !!}</strong>
                            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif

                        @if($isMassAdhesionMode)
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="date_adhesion">Date d'Adhésion <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_adhesion') is-invalid @enderror" id="date_adhesion" wire:model="date_adhesion">
                                    @error('date_adhesion') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4 form-group" wire:ignore>
                                    <label for="cycle_id_mass">Cycle <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('cycle_id') is-invalid @enderror" id="cycle_id_mass" wire:model.live="cycle_id">
                                        <option value="">Choisir un cycle</option>
                                        @foreach($cycles as $cycle)
                                            <option value="{{ $cycle->id }}">{{ $cycle->libelle }}</option>
                                        @endforeach
                                    </select>
                                    @error('cycle_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-4 form-group" wire:ignore>
                                    <label for="type_id_mass">Ministère <span class="text-danger">*</span></label>
                                    <select class="form-control select2bs4 @error('type_id') is-invalid @enderror" id="type_id_mass" wire:model.live="type_id">
                                        <option value="">Choisir un ministère</option>
                                        @foreach($types as $type)
                                            <option value="{{ $type->id }}">{{ $type->libelle }}</option>
                                        @endforeach
                                    </select>
                                    @error('type_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            @if($cycle_id && $type_id)
                                <hr>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Rechercher par matricule, nom, prénom..." wire:model.live="search">
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="selectAll" wire:model.live="selectAll">
                                            <label class="custom-control-label" for="selectAll">Tout cocher</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Matricule</th>
                                                <th>Nom</th>
                                                <th>Prénom</th>
                                                <th>Budget</th>
                                                <th>Mise</th>
                                                <th>Objectif</th>
                                                <th>Adhérer</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($this->getFilteredMembers() as $member)
                                                <tr>
                                                    <td>{{ $member->matricule }}</td>
                                                    <td>{{ $member->nom }}</td>
                                                    <td>{{ $member->prenom }}</td>
                                                    <td>
                                                        <input type="number" step="any" class="form-control" wire:model.defer="selectedMembers.{{ $member->id }}.budget" @if(!isset($selectedMembers[$member->id])) disabled @endif>
                                                        @error('selectedMembers.' . $member->id . '.budget') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <input type="number" step="any" class="form-control" wire:model.defer="selectedMembers.{{ $member->id }}.mise" @if(!isset($selectedMembers[$member->id])) disabled @endif>
                                                        @error('selectedMembers.' . $member->id . '.mise') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control" wire:model.defer="selectedMembers.{{ $member->id }}.objectif" @if(!isset($selectedMembers[$member->id])) disabled @endif>
                                                        @error('selectedMembers.' . $member->id . '.objectif') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </td>
                                                    <td>
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" class="custom-control-input" id="adhere-{{ $member->id }}" wire:model.live="selectedMembers.{{ $member->id }}.is_active">
                                                            <label class="custom-control-label" for="adhere-{{ $member->id }}"></label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">Aucun membre trouvé pour ce ministère et ce cycle, ou déjà adhéré.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @else
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group" wire:ignore>
                                        <label for="membre_id">Membre <span class="text-danger">*</span></label>
                                        <select class="form-control select2bs4 @error('membre_id') is-invalid @enderror" id="membre_id">
                                            <option value="">Choisir un membre</option>
                                            @foreach($membres as $membre)
                                                <option value="{{ $membre->id }}" @if($membre->id == $membre_id) selected @endif data-type-id="{{ $membre->type->id }}">{{ $membre->nom }} {{ $membre->prenom }} ({{$membre->matricule}} | {{$membre->type->libelle}})</option>
                                        @endforeach
                                        </select>
                                    </div>
                                    @error('membre_id') <span class="text-danger">{{ $message }}</span> @enderror

                                    <div class="form-group" wire:ignore>
                                        <label for="cycle_id">Cycle <span class="text-danger">*</span></label>
                                        <select class="form-control select2bs4 @error('cycle_id') is-invalid @enderror" id="cycle_id" @if($isEditMode) disabled @endif>
                                            <option value="">Choisir un cycle</option>
                                            @foreach($cycles as $cycle)
                                                <option value="{{ $cycle->id }}" @if($cycle->id == $cycle_id) selected @endif>{{ $cycle->libelle }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('cycle_id') <span class="text-danger">{{ $message }}</span> @enderror

                                    <div class="form-group">
                                        <label for="date_adhesion">Date d'Adhésion <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('date_adhesion') is-invalid @enderror" id="date_adhesion" wire:model="date_adhesion">
                                        @error('date_adhesion') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="budjet">Budget</label>
                                        <input type="number" step="any" class="form-control @error('budjet') is-invalid @enderror" id="budjet" placeholder="Entrez le budget" wire:model.defer="budjet">
                                        @error('budjet') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="mise">Mise</label>
                                        <input type="number" step="any" class="form-control @error('mise') is-invalid @enderror" id="mise" placeholder="Entrez la mise" wire:model.defer="mise">
                                        @error('mise') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="objectif">Objectif</label>
                                        <input type="text" class="form-control @error('objectif') is-invalid @enderror" id="objectif" placeholder="Entrez l'objectif" wire:model.defer="objectif">
                                        @error('objectif') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="observaion">Observation</label>
                                        <textarea class="form-control @error('observaion') is-invalid @enderror" id="observaion" wire:model.defer="observaion"></textarea>
                                        @error('observaion') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="is_active" wire:model.defer="is_active">
                                            <label class="custom-control-label" for="is_active">Actif</label>
                                        </div>
                                        @error('is_active') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('adhesions') }}" wire:navigate class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary" {{ (!empty($selectedMembers) || $isEditMode)? '' : 'disabled' }}>{{ $isEditMode ? 'Modifier' : ($isMassAdhesionMode ? 'Enregistrer les Adhésions' : 'Créer') }}</button>
                    </div>
                </form>
                @else
                <div class="card-body">
                    <div class="alert alert-warning">
                        Vous n'avez pas la permission d\'accéder à ce formulaire.
                    </div>
                </div>
                @endcan
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        $(function () {
            // Initialize Select2 Elements
            $('#membre_id').select2({
                theme: 'bootstrap4'
            }).on('change', function () {
                var selectedOption = $(this).find('option:selected');
                var typeId = selectedOption.data('type-id');
                @this.set('membre_id', $(this).val());
                @this.set('type_id', typeId);
            });

            $('#cycle_id').select2({
                theme: 'bootstrap4'
            }).on('change', function () {
                @this.set('cycle_id', $(this).val());
            });

            // Initialize Select2 for mass adhesion fields if they exist
            if ($('#cycle_id_mass').length) {
                $('#cycle_id_mass').select2({
                    theme: 'bootstrap4'
                }).on('change', function () {
                    @this.set('cycle_id', $(this).val());
                });
            }
            if ($('#type_id_mass').length) {
                $('#type_id_mass').select2({
                    theme: 'bootstrap4'
                }).on('change', function () {
                    @this.set('type_id', $(this).val());
                });
            }
        });
    </script>
    @endpush
</div>
