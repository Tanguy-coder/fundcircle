<div>
    @include('layouts.partials.contentHeader', ['title' => 'Dashboard'])
    <!-- Main content -->
    <section class="content animated bounceIn">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $totalMembres }}</h3>
                            <p>Total Membres</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-stalker"></i>
                        </div>
                        <a href="{{ route('membres') }}" class="small-box-footer" wire:navigate>Plus d'infos <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $totalCycles }}</h3>
                            <p>Total Cycles</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-refresh"></i>
                        </div>
                        <a href="{{ route('cycles') }}" class="small-box-footer" wire:navigate>Plus d'infos <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $totalCollectes }}</h3>
                            <p>Total Collectes</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-cash"></i>
                        </div>
                        <a href="{{ route('collectes') }}" class="small-box-footer" wire:navigate>Plus d'infos <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $totalUsers }}</h3>
                            <p>Total Utilisateurs</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="{{ route('users') }}" class="small-box-footer" wire:navigate>Plus d'infos <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
            </div>
            <!-- /.row -->

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-door-open"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Séances Ouvertes</span>
                            <span class="info-box-number">{{ $openSeances }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-secondary elevation-1"><i class="fas fa-history"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Cycles en cours</span>
                            <span class="info-box-number">{{ $ongoingCycles }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="info-box mb-3">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-dollar-sign"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Montant Cotisé (Cycles en cours)</span>
                            <span class="info-box-number">{{ number_format($montantCotiseCyclesEnCours, 2, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <section class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Évolution des cotisations par ministère</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="collectionsByTypeChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </section>
            </div>

            <div class="row">
                <section class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i>Évolution des retraits par ministère</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="restitutionsByTypeChart" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </section>
            </div>

            <div class="row">
                <!-- Left col -->
                <section class="col-lg-7 connectedSortable">
                    <!-- Custom tabs (Charts with tabs)-->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-pie mr-1"></i>
                                Membres par Ministère
                            </h3>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content p-0">
                                <div class="chart tab-pane active" id="revenue-chart"
                                     style="position: relative; height: 300px;">
                                    <canvas id="membresByTypeChart" height="300" style="height: 300px;"></canvas>
                                 </div>
                            </div>
                        </div><!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </section>
                <!-- /.Left col -->
                <!-- right col -->
                <section class="col-lg-5 connectedSortable">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Dernières Activités</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body p-0">
                            <ul class="products-list product-list-in-card pl-2 pr-2">
                                @forelse($latestActivities as $activity)
                                <li class="item">
                                    <div class="product-info">
                                        <a href="javascript:void(0)" class="product-title">{{ $activity->action }}
                                        <span class="badge badge-info float-right">{{ $activity->created_at->diffForHumans() }}</span></a>
                                        <span class="product-description">
                                        {{ $activity->username }} - {{ $activity->description }}
                                        </span>
                                    </div>
                                </li>
                                @empty
                                <li class="item">
                                    <div class="product-info">
                                        <p class="product-description text-center">Aucune activité récente.</p>
                                    </div>
                                </li>
                                @endforelse
                            </ul>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer text-center">
                            <a href="{{ route('action-logs') }}" class="uppercase" wire:navigate>Voir toutes les activités</a>
                        </div>
                        <!-- /.card-footer -->
                    </div>
                </section>
                <!-- right col -->
            </div>

        </div><!--/. container-fluid -->
    </section>
    <!-- /.content -->

    @push('scripts')
    <script>
        $(function() {
            var pieCtx = document.getElementById('membresByTypeChart').getContext('2d');
            var pieChart = new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: {!! json_encode($membresByType->pluck('libelle')) !!},
                    datasets: [{
                        data: {!! json_encode($membresByType->pluck('total')) !!},
                        backgroundColor: [
                            '#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de'
                        ],
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    legend: {
                        position: 'right',
                    }
                }
            });

            var collectionsCtx = document.getElementById('collectionsByTypeChart').getContext('2d');
            var collectionsChart = new Chart(collectionsCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: {!! json_encode($collectionsByType['datasets']) !!}
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    scales: {
                        x: { stacked: true },
                        y: { stacked: true }
                    }
                }
            });

            var restitutionsCtx = document.getElementById('restitutionsByTypeChart').getContext('2d');
            var restitutionsChart = new Chart(restitutionsCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: {!! json_encode($restitutionsByType['datasets']) !!}
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    scales: {
                        x: { stacked: true },
                        y: { stacked: true }
                    }
                }
            });
        });
    </script>
    @endpush
</div>
