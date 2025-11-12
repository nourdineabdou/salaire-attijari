<x-layouts.main :title="__('Dashboard')">
    <div class="container py-5">
        <h2 class="mb-4 text-center">Dashboard Intégration Salaire</h2>
        <div class="row justify-content-center">
            <div class="col-md-3 mb-3">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title">Aujourd'hui</h5>
                        <p class="display-5 fw-bold text-primary">{{ $salaireToday ?? 0 }}</p>
                        <span class="text-muted">Salaires intégrés</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title">Hier</h5>
                        <p class="display-5 fw-bold text-success">{{ $salaireYesterday ?? 0 }}</p>
                        <span class="text-muted">Salaires intégrés</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title">Mois en cours</h5>
                        <p class="display-5 fw-bold text-warning">{{ $salaireThisMonth ?? 0 }}</p>
                        <span class="text-muted">Salaires intégrés</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title">Mois passé</h5>
                        <p class="display-5 fw-bold text-danger">{{ $salaireLastMonth ?? 0 }}</p>
                        <span class="text-muted">Salaires intégrés</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.main>
