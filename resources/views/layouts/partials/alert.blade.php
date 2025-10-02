<div class="row mt-2">
    <div class="col-md-1"></div>
    <div class="col-md-10">
        @if (session('alert-success'))
        <div class="alert text-center alert-success alert-dismissible fade show" role="alert">
            <strong class="text-center">{!! session('alert-success') !!}</strong>
            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if (session('alert-warning'))
        <div class="alert text-center alert-warning alert-dismissible fade show" role="alert">
            <strong class="text-center">{!! session('alert-warning') !!}</strong>
            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if (session('alert-info'))
        <div class="alert text-center alert-info alert-dismissible fade show" role="alert">
            <strong class="text-center">{!! session('alert-info') !!}</strong>
            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if (session('alert-danger'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong class="text-center">{!! session('alert-danger') !!}</strong>
            <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

    </div>
    <div class="col-md-1"></div>
</div>
