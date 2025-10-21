<div>
    @include('layouts.partials.contentHeader', ['title' => 'Dashboard'])
    <!-- Main content -->
    <section class="content animate__animated animate__fadeInUp">
        <div class="container-fluid">
              <!-- Statistiques Principales -->
    <div class="row mb-3">
        <!-- Total Membres -->
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="info-box shadow-sm border-left border-primary animate__animated">
                <span class="info-box-icon bg-primary elevation-2"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Total Membres</span>
                    <span class="info-box-number text-right text-3xl text-secondary">{{ $totalMembres }}</span>
                    <a href="{{ route('membres') }}" class="small-text text-primary" wire:navigate>
                        Consulter <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Cycles -->
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="info-box shadow-sm border-left border-info animate__animated">
                <span class="info-box-icon bg-info elevation-2"><i class="fas fa-sync-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Total Cycles</span>
                    <span class="info-box-number text-3xl text-right text-secondary">{{ $totalCycles }}</span>
                    <a href="{{ route('cycles') }}" class="small-text text-info" wire:navigate>
                        Consulter <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Collectes -->
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="info-box shadow-sm border-left border-success animate__animated">
                <span class="info-box-icon bg-success elevation-2"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Total Collectes</span>
                    <span class="info-box-number text-right text-3xl text-secondary">{{ $totalCollectes }}</span>
                    <a href="{{ route('collectes') }}" class="small-text text-success" wire:navigate>
                        Consulter <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Total Utilisateurs -->
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="info-box shadow-sm border-left border-warning animate__animated">
                <span class="info-box-icon bg-warning elevation-2"><i class="fas fa-user-tie"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted">Total Utilisateurs</span>
                    <span class="info-box-number text-right text-3xl text-secondary">{{ $totalUsers }}</span>
                    <a href="{{ route('users') }}" class="small-text text-warning" wire:navigate>
                        Consulter <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Indicateurs Clés en Temps Réel -->
    <div class="row mb-4">
        <!-- Séances Ouvertes -->
        <div class="col-md-4">
            <div class="card bg-light border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <small class="text-muted d-block mb-2">Séances Ouvertes</small>
                        <h3 class="text-primary font-weight-bold mb-0">{{ $openSeances }}</h3>
                    </div>
                    <div class="text-primary card-icon">
                        <i class="fas fa-door-open"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cycles en Cours -->
        <div class="col-md-4">
            <div class="card bg-light border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <small class="text-muted d-block mb-2">Cycles en Cours</small>
                        <h3 class="text-info font-weight-bold mb-0">{{ $ongoingCycles }}</h3>
                    </div>
                    <div class="text-info card-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Montant Cotisé -->
        <div class="col-md-4">
            <div class="card bg-light border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <small class="text-muted d-block mb-2">Montant Cotisé</small>
                        <h3 class="text-success font-weight-bold mb-0">
                            {{ number_format($montantCotiseCyclesEnCours, 0, ',', ' ') }} FCFA
                        </h3>
                    </div>
                    <div class="text-success card-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

            <div class="row mb-4">
                <!-- Gestion des Séances -->

                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-dark">
                                    <i class="fas fa-calendar-times text-danger mr-2"></i>Gestion des Séances
                                </h5>
                                @if ($seancesToClose->isNotEmpty() || $seancesClosingSoon->isNotEmpty())
                                    @can('UPDATE_SEANCES')
                                        <div>
                                            <div class="custom-control custom-switch d-inline-block mr-3">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="selectAllSeancesToClose" wire:model.live="selectAllSeancesToClose">
                                                <label class="custom-control-label small"
                                                    for="selectAllSeancesToClose">Sélectionner tout</label>
                                            </div>
                                            <button wire:click="closeSelectedSeances" wire:confirm="Êtes-vous sûr ?"
                                                class="btn btn-sm btn-danger"
                                                @if (empty($selectedSeancesToClose)) disabled @endif>
                                                <i class="fas fa-check mr-1"></i>Fermer les sélections
                                            </button>
                                        </div>
                                    @endcan
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($seancesToClose->isEmpty() && $seancesClosingSoon->isEmpty())
                                <div class="alert alert-info border-0 text-center rounded-lg mb-0">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <strong>Aucune séance à traiter</strong> - Tous les cycles sont à jour.
                                </div>
                            @else
                                @if ($seancesToClose->isNotEmpty())
                                    <div class="mb-4">
                                        <h6 class="text-danger mb-3">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>Séances en Retard
                                        </h6>
                                        <div class="table-responsive">
                                            <table class="table table-hover table-sm mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th style="width: 40px;"><i class="fas fa-check"></i></th>
                                                        <th>ID</th>
                                                        <th>Cycle</th>
                                                        <th>Date</th>
                                                        <th class="text-center">Retard</th>
                                                        @can('UPDATE_SEANCES')
                                                            <th style="width: 80px;" class="text-center">Action</th>
                                                        @endcan
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($seancesToClose as $seance)
                                                        <tr class="border-left border-danger">
                                                            <td>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox"
                                                                        class="custom-control-input"
                                                                        id="seance-{{ $seance->id }}"
                                                                        wire:model.live="selectedSeancesToClose"
                                                                        value="{{ $seance->id }}">
                                                                    <label class="custom-control-label"
                                                                        for="seance-{{ $seance->id }}"></label>
                                                                </div>
                                                            </td>
                                                            <td><strong>#{{ $seance->id }}</strong></td>
                                                            <td>{{ $seance->cycle->libelle }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($seance->date)->format('d/m/Y') }}
                                                            </td>
                                                            <td class="text-center">
                                                                <span class="badge badge-danger">
                                                                    {{ (int) \Carbon\Carbon::parse($seance->date)->diffInDays(now()) }}
                                                                    j
                                                                </span>
                                                            </td>
                                                            @can('UPDATE_SEANCES')
                                                                <td class="text-center">
                                                                    <button wire:click="closeSeance({{ $seance->id }})"
                                                                        wire:confirm="Confirmer ?"
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        title="Fermer la séance">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                </td>
                                                            @endcan
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                @if ($seancesClosingSoon->isNotEmpty())
                                    <div>
                                        <h6 class="text-warning mb-3">
                                            <i class="fas fa-clock mr-2"></i>Séances à Venir (1-5 jours)
                                        </h6>
                                        <div class="table-responsive">
                                            <table class="table table-hover table-sm mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th style="width: 40px;"><i class="fas fa-check"></i></th>
                                                        <th>ID</th>
                                                        <th>Cycle</th>
                                                        <th>Date</th>
                                                        <th class="text-center">Reste</th>
                                                        @can('UPDATE_SEANCES')
                                                            <th style="width: 80px;" class="text-center">Action</th>
                                                        @endcan
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($seancesClosingSoon as $seance)
                                                        <tr class="border-left border-warning">
                                                            <td>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox"
                                                                        class="custom-control-input"
                                                                        id="seance-{{ $seance->id }}"
                                                                        wire:model.live="selectedSeancesToClose"
                                                                        value="{{ $seance->id }}">
                                                                    <label class="custom-control-label"
                                                                        for="seance-{{ $seance->id }}"></label>
                                                                </div>
                                                            </td>
                                                            <td><strong>#{{ $seance->id }}</strong></td>
                                                            <td>{{ $seance->cycle->libelle }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($seance->date)->format('d/m/Y') }}
                                                            </td>
                                                            <td class="text-center">
                                                                <span class="badge badge-warning">
                                                                    {{ (int) \Carbon\Carbon::parse($seance->date)->diffInDays(now()) }}
                                                                    j
                                                                </span>
                                                            </td>
                                                            @can('UPDATE_SEANCES')
                                                                <td class="text-center">
                                                                    <button wire:click="closeSeance({{ $seance->id }})"
                                                                        wire:confirm="Confirmer ?"
                                                                        class="btn btn-sm btn-outline-warning"
                                                                        title="Fermer la séance">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                </td>
                                                            @endcan
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Gestion des Cycles -->

                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-dark">
                                    <i class="fas fa-sync-alt text-danger mr-2"></i>Gestion des Cycles
                                </h5>
                                @if ($cyclesToClose->isNotEmpty() || $cyclesClosingSoon->isNotEmpty())
                                    @can('UPDATE_CYCLES')
                                        <div>
                                            <div class="custom-control custom-switch d-inline-block mr-3">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="selectAllCyclesToClose" wire:model.live="selectAllCyclesToClose">
                                                <label class="custom-control-label small"
                                                    for="selectAllCyclesToClose">Sélectionner tout</label>
                                            </div>
                                            <button wire:click="closeSelectedCycles" wire:confirm="Êtes-vous sûr ?"
                                                class="btn btn-sm btn-danger"
                                                @if (empty($selectedCyclesToClose)) disabled @endif>
                                                <i class="fas fa-check mr-1"></i>Fermer les sélections
                                            </button>
                                        </div>
                                    @endcan
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($cyclesToClose->isEmpty() && $cyclesClosingSoon->isEmpty())
                                <div class="alert alert-info border-0 text-center rounded-lg mb-0">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <strong>Aucun cycle à traiter</strong> - Tous les cycles sont à jour.
                                </div>
                            @else
                                @if ($cyclesToClose->isNotEmpty())
                                    <div class="mb-4">
                                        <h6 class="text-danger mb-3">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>Cycles en Retard
                                        </h6>
                                        <div class="table-responsive">
                                            <table class="table table-hover table-sm mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th style="width: 40px;"><i class="fas fa-check"></i></th>
                                                        <th>ID</th>
                                                        <th>Libellé</th>
                                                        <th>Date Fin</th>
                                                        <th class="text-center">Retard</th>
                                                        @can('UPDATE_CYCLES')
                                                            <th style="width: 80px;" class="text-center">Action</th>
                                                        @endcan
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($cyclesToClose as $cycle)
                                                        <tr class="border-left border-danger">
                                                            <td>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox"
                                                                        class="custom-control-input"
                                                                        id="cycle-{{ $cycle->id }}"
                                                                        wire:model.live="selectedCyclesToClose"
                                                                        value="{{ $cycle->id }}">
                                                                    <label class="custom-control-label"
                                                                        for="cycle-{{ $cycle->id }}"></label>
                                                                </div>
                                                            </td>
                                                            <td><strong>#{{ $cycle->id }}</strong></td>
                                                            <td>{{ $cycle->libelle }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($cycle->date_fin)->format('d/m/Y') }}
                                                            </td>
                                                            <td class="text-center">
                                                                <span class="badge badge-danger">
                                                                    {{ (int) \Carbon\Carbon::parse($cycle->date_fin)->diffInDays(now()) }}
                                                                    j
                                                                </span>
                                                            </td>
                                                            @can('UPDATE_CYCLES')
                                                                <td class="text-center">
                                                                    <button wire:click="closeCycle({{ $cycle->id }})"
                                                                        wire:confirm="Confirmer ?"
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        title="Fermer le cycle">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                </td>
                                                            @endcan
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                @if ($cyclesClosingSoon->isNotEmpty())
                                    <div>
                                        <h6 class="text-warning mb-3">
                                            <i class="fas fa-clock mr-2"></i>Cycles à Venir (1-5 jours)
                                        </h6>
                                        <div class="table-responsive">
                                            <table class="table table-hover table-sm mb-0">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th style="width: 40px;"><i class="fas fa-check"></i></th>
                                                        <th>ID</th>
                                                        <th>Libellé</th>
                                                        <th>Date Fin</th>
                                                        <th class="text-center">Reste</th>
                                                        @can('UPDATE_CYCLES')
                                                            <th style="width: 80px;" class="text-center">Action</th>
                                                        @endcan
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($cyclesClosingSoon as $cycle)
                                                        <tr class="border-left border-warning">
                                                            <td>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox"
                                                                        class="custom-control-input"
                                                                        id="cycle-{{ $cycle->id }}"
                                                                        wire:model.live="selectedCyclesToClose"
                                                                        value="{{ $cycle->id }}">
                                                                    <label class="custom-control-label"
                                                                        for="cycle-{{ $cycle->id }}"></label>
                                                                </div>
                                                            </td>
                                                            <td><strong>#{{ $cycle->id }}</strong></td>
                                                            <td>{{ $cycle->libelle }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($cycle->date_fin)->format('d/m/Y') }}
                                                            </td>
                                                            <td class="text-center">
                                                                <span class="badge badge-warning">
                                                                    {{ (int) \Carbon\Carbon::parse($cycle->date_fin)->diffInDays(now()) }}
                                                                    j
                                                                </span>
                                                            </td>
                                                            @can('UPDATE_CYCLES')
                                                                <td class="text-center">
                                                                    <button wire:click="closeCycle({{ $cycle->id }})"
                                                                        wire:confirm="Confirmer ?"
                                                                        class="btn btn-sm btn-outline-warning"
                                                                        title="Fermer le cycle">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                </td>
                                                            @endcan
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>



            <!-- Graphiques -->
            <div class="row mb-4">
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 text-dark">
                                <i class="fas fa-chart-bar text-primary mr-2"></i>Cotisations par Ministère
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="collectionsByTypeChart" height="250"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 text-dark">
                                <i class="fas fa-chart-bar text-info mr-2"></i>Retraits par Ministère
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="restitutionsByTypeChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Distribution Membres -->
            <div class="row mb-2">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 text-dark">
                                <i class="fas fa-chart-pie text-success mr-2"></i>Distribution Membres par Ministère
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="membresByTypeChart" height="500"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Dernières Activités -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0 text-dark">
                                <i class="fas fa-history text-warning mr-2"></i>Dernières Activités
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @forelse($latestActivities as $activity)
                                <div class="d-flex border-bottom p-3">
                                    <div class="mr-3 pt-1">
                                        <span class="badge badge-primary"><i class="fas fa-circle"
                                                style="font-size: 0.5rem;"></i></span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 font-weight-600">{{ $activity->action }} par
                                            {{ $activity->username }}</h6>
                                        <small class="text-muted d-block">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($activity->description), 120) }}
                                            <a href="{{ route('action-logs') }}" wire:navigate>Lire plus</a>
                                        </small>

                                        <small class="text-muted d-block mt-1"><i
                                                class="far fa-clock mr-1"></i>{{ $activity->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="p-5 text-center">
                                    <i class="fas fa-inbox text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <p class="text-muted mt-3 mb-0">Aucune activité récente</p>
                                </div>
                            @endforelse
                        </div>
                        @if ($latestActivities->count() > 0)
                            <div class="card-footer bg-light border-top text-center">
                                <a href="{{ route('action-logs') }}" class="btn btn-sm btn-link text-decoration-none"
                                    wire:navigate>
                                    Voir toutes les activités <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>


        </div>
    </section>

    @push('scripts')
        <script>
            console.log('Dashboard script loaded.');

            function initDashboardCharts() {
                console.log('initDashboardCharts called.');

                // Destroy existing charts if they exist to prevent memory leaks
                if (window.membresByTypeChart instanceof Chart) {
                    console.log('Destroying old membresByTypeChart.');
                    window.membresByTypeChart.destroy();
                }
                if (window.collectionsByTypeChart instanceof Chart) {
                    console.log('Destroying old collectionsByTypeChart.');
                    window.collectionsByTypeChart.destroy();
                }
                if (window.restitutionsByTypeChart instanceof Chart) {
                    console.log('Destroying old restitutionsByTypeChart.');
                    window.restitutionsByTypeChart.destroy();
                }

                try {
                    // Pie Chart - Membres par Type
                    var pieCtx = document.getElementById('membresByTypeChart');
                    if (pieCtx) {
                        console.log('membresByTypeChart canvas found.');
                        pieCtx = pieCtx.getContext('2d');
                        window.membresByTypeChart = new Chart(pieCtx, {
                            type: 'doughnut',
                            data: {
                                labels: {!! json_encode($membresByType->pluck('libelle')) !!},
                                datasets: [{
                                    data: {!! json_encode($membresByType->pluck('total')) !!},
                                    backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#17a2b8',
                                        '#6c757d'
                                    ],
                                    borderColor: '#fff',
                                    borderWidth: 2
                                }]
                            },
                            options: {
                                maintainAspectRatio: false,
                                responsive: true,
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            padding: 15,
                                            font: {
                                                size: 12
                                            }
                                        }
                                    }
                                }
                            }
                        });
                        console.log('membresByTypeChart created.');
                    } else {
                        console.error('membresByTypeChart canvas not found.');
                    }

                    // Bar Chart - Collections
                    var collectionsCtx = document.getElementById('collectionsByTypeChart');
                    if (collectionsCtx) {
                        console.log('collectionsByTypeChart canvas found.');
                        collectionsCtx = collectionsCtx.getContext('2d');
                        window.collectionsByTypeChart = new Chart(collectionsCtx, {
                            type: 'bar',
                            data: {
                                labels: {!! json_encode($chartLabels) !!},
                                datasets: {!! json_encode($collectionsByType['datasets']) !!}
                            },
                            options: {
                                maintainAspectRatio: false,
                                responsive: true,
                                plugins: {
                                    legend: {
                                        display: true,
                                        position: 'top'
                                    }
                                },
                                scales: {
                                    x: {
                                        stacked: true
                                    },
                                    y: {
                                        stacked: true
                                    }
                                }
                            }
                        });
                        console.log('collectionsByTypeChart created.');
                    } else {
                        console.error('collectionsByTypeChart canvas not found.');
                    }

                    // Bar Chart - Restitutions
                    var restitutionsCtx = document.getElementById('restitutionsByTypeChart');
                    if (restitutionsCtx) {
                        console.log('restitutionsByTypeChart canvas found.');
                        restitutionsCtx = restitutionsCtx.getContext('2d');
                        window.restitutionsByTypeChart = new Chart(restitutionsCtx, {
                            type: 'bar',
                            data: {
                                labels: {!! json_encode($chartLabels) !!},
                                datasets: {!! json_encode($restitutionsByType['datasets']) !!}
                            },
                            options: {
                                maintainAspectRatio: false,
                                responsive: true,
                                plugins: {
                                    legend: {
                                        display: true,
                                        position: 'top'
                                    }
                                },
                                scales: {
                                    x: {
                                        stacked: true
                                    },
                                    y: {
                                        stacked: true
                                    }
                                }
                            }
                        });
                        console.log('restitutionsByTypeChart created.');
                    } else {
                        console.error('restitutionsByTypeChart canvas not found.');
                    }
                } catch (e) {
                    console.error('Error creating charts:', e);
                }
            }

            document.addEventListener('livewire:navigated', () => {
                console.log('livewire:navigated event fired.');
                initDashboardCharts();
            });

            Livewire.hook('morph.updated', ({
                el,
                component
            }) => {
                console.log('Livewire morph.updated hook fired.');
                initDashboardCharts();
            });
        </script>
    @endpush
</div>
