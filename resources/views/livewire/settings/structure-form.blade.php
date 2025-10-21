<div>
    @include('layouts.partials.contentHeader', ['title' => 'Informations sur la Structure'])

    <div class="content">
        <div class="container-fluid row">
            <div class="card card-primary card-outline rounded-xl col-md-8 offset-2">
                <div class="card-header">
                    <h3 class="card-title">Paramètres de la structure</h3>
                </div>
                @can('EDIT_STRUCTURE')
                <form wire:submit.prevent="save">
                    <div class="card-body">
                        <div class="row">
                            <!-- Nom de la structure -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nom">Nom de la structure <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" wire:model="nom">
                                    @error('nom') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" wire:model="email">
                                    @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Telephone 1 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="telephone1">Téléphone 1</label>
                                    <input type="text" class="form-control @error('telephone1') is-invalid @enderror" id="telephone1" wire:model="telephone1">
                                    @error('telephone1') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Telephone 2 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="telephone2">Téléphone 2</label>
                                    <input type="text" class="form-control @error('telephone2') is-invalid @enderror" id="telephone2" wire:model="telephone2">
                                    @error('telephone2') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Site web -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="siteweb">Site web</label>
                                    <input type="url" class="form-control @error('siteweb') is-invalid @enderror" id="siteweb" wire:model="siteweb">
                                    @error('siteweb') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Devise -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="devise">Devise</label>
                                    <input type="text" class="form-control @error('devise') is-invalid @enderror" id="devise" wire:model="devise">
                                    @error('devise') <span class="invalid-feedback">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Adresse -->
                        <div class="form-group">
                            <label for="adresse">Adresse</label>
                            <textarea class="form-control @error('adresse') is-invalid @enderror" id="adresse" wire:model="adresse" rows="3"></textarea>
                            @error('adresse') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <!-- Logo -->
                        <div class="form-group">
                            <label for="logo">Logo</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="logo" wire:model="newLogo">
                                <label class="custom-file-label" for="logo">Choisir un fichier</label>
                            </div>
                            @error('newLogo') <span class="text-danger d-block mt-1">{{ $message }}</span> @enderror

                            <div wire:loading wire:target="newLogo" class="mt-2">Téléchargement...</div>

                            <div class="mt-3">
                                @if ($newLogo)
                                    <p>Aperçu du nouveau logo :</p>
                                    <img src="{{ $newLogo->temporaryUrl() }}" alt="Aperçu du logo" class="img-thumbnail rounded-circle" width="150" height="150" style="object-fit: cover;">
                                @elseif ($logo)
                                    <p>Logo actuel :</p>
                                    <img src="{{ asset('storage/' . $logo) }}" alt="Logo actuel" class="img-thumbnail rounded-circle" width="150" height="150" style="object-fit: cover;">
                                @endif
                            </div>
                        </div>

                        @if (session()->has('message'))
                            <div class="alert alert-success mt-3 animate__animated animate__fadeInUp">
                                {{ session('message') }}
                            </div>
                        @endif
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('dashboard') }}" wire:navigate class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">
                            <span wire:loading wire:target="save" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Enregistrer
                        </button>
                    </div>
                </form>
                @else
                <div class="card-body">
                    <div class="alert alert-warning">
                        Vous n'avez pas la permission de modifier les informations de la structure.
                    </div>
                </div>
                @endcan
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script>
    $(function () {
        bsCustomFileInput.init();
    });
</script>
@endpush
