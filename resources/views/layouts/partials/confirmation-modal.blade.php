<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog"
    aria-labelledby="confirmationModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white text-center">
                <h5 class="modal-title " id="confirmationModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i> {{ $title ?? 'Confirmation de suppression' }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p>{{ $message ?? 'Voulez-vous vraiment supprimer cet élément ?' }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Annuler
                </button>
                <button type="button" class="btn btn-danger" wire:click="{{ $confirmAction ?? 'deleteConfirmed' }}">
                    Confirmer
                </button>
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script>
            Livewire.on('showBootstrapModal', () => {
                $('#confirmationModal').modal('show');
            });

            Livewire.on('hideBootstrapModal', () => {
                $('#confirmationModal').modal('hide');
            });

            $('#confirmationModal').on('hidden.bs.modal', function () {
                Livewire.find(
                    document.querySelector('[wire\\:id]').getAttribute('wire:id')
                ).set('show', false);
            });
        </script>
    @endpush
@endonce
