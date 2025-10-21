
<div class="row mt-2">
    <div class="col-md-12">
        @if (session('alert-success'))
        <div class="alert text-center alert-success alert-dismissible animate__animated animate__fadeInRight" role="alert">
            <i class="fas fa-check-circle mr-2"></i> <strong class="text-center">{!! session('alert-success') !!}</strong>
            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if (session('alert-warning'))
        <div class="alert text-center alert-warning alert-dismissible animate__animated animate__fadeInRight" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i> <strong class="text-center">{!! session('alert-warning') !!}</strong>
            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if (session('alert-info'))
        <div class="alert text-center alert-info alert-dismissible animate__animated animate__fadeInRight" role="alert">
            <i class="fas fa-info-circle mr-2"></i> <strong class="text-center">{!! session('alert-info') !!}</strong>
            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if (session('alert-danger'))
        <div class="alert alert-danger alert-dismissible animate__animated animate__fadeInRight text-center" role="alert">
            <i class="fas fa-times-circle mr-2"></i> <strong class="text-center">{!! session('alert-danger') !!}</strong>
            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

    </div>
</div>
