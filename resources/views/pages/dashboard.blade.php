@extends('layouts.master')

@section('content')

    {{-- Page Header --}}
    <div class="pagetitle">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1>Tableau de bord</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                        <li class="breadcrumb-item active">Tableau de bord</li>
                    </ol>
                </nav>
            </div>
            <span class="badge bg-primary px-3 py-2" style="font-size:0.82rem;">
                <i class="bi bi-calendar3 me-1"></i> {{ now()->format('d M Y') }}
            </span>
        </div>
    </div>

    <section class="section dashboard">

        {{-- ── Stat Cards ── --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-9">
                <div class="row">
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card info-card sales-card h-100">
                            <div class="card-body d-flex align-items-center gap-3">
                                <div class="card-icon"><i class="bi bi-cart-check-fill"></i></div>
                                <div>
                                    <p class="card-title mb-1">Ventes <span>| Ce mois</span></p>
                                    <h6>{{ number_format($ventes_mois, 0, ',', ' ') }} FCFA</h6>
                                    <div class="d-flex align-items-center gap-1 mt-1">
                                        <span class="badge bg-primary">{{ $total_stats['ventes'] }}</span>
                                        <small class="text-muted">transactions</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card info-card revenue-card h-100">
                            <div class="card-body d-flex align-items-center gap-3">
                                <div class="card-icon"><i class="bi bi-bag-check-fill"></i></div>
                                <div>
                                    <p class="card-title mb-1">Achats <span>| Ce mois</span></p>
                                    <h6>{{ number_format($achats_mois, 0, ',', ' ') }} FCFA</h6>
                                    <div class="d-flex align-items-center gap-1 mt-1">
                                        <span class="badge bg-secondary">{{ $total_stats['achats'] }}</span>
                                        <small class="text-muted">achats</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card info-card customers-card h-100">
                            <div class="card-body d-flex align-items-center gap-3">
                                <div class="card-icon"><i class="bi bi-cash-coin"></i></div>
                                <div>
                                    <p class="card-title mb-1">Encaissements <span>| Ce mois</span></p>
                                    <h6>{{ number_format($encaissements_mois, 0, ',', ' ') }} FCFA</h6>
                                    <div class="d-flex align-items-center gap-1 mt-1">
                                        <span class="badge bg-info">{{ $total_stats['encaissements'] }}</span>
                                        <small class="text-muted">encaissements</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card info-card warning-card h-100">
                            <div class="card-body d-flex align-items-center gap-3">
                                <div class="card-icon"><i class="bi bi-arrow-down-circle-fill"></i></div>
                                <div>
                                    <p class="card-title mb-1">Décaissements <span>| Ce mois</span></p>
                                    <h6>{{ number_format($decaissements_mois, 0, ',', ' ') }} FCFA</h6>
                                    <div class="d-flex align-items-center gap-1 mt-1">
                                        <span class="badge bg-dark">{{ $total_stats['decaissements'] }}</span>
                                        <small class="text-muted">décaissements</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card info-card h-100">
                            <div class="card-body d-flex align-items-center gap-3">
                                <div class="card-icon"><i class="bi bi-people-fill"></i></div>
                                <div>
                                    <p class="card-title mb-1">Clients</p>
                                    <h6>{{ $total_stats['clients'] }}</h6>
                                    <small class="text-muted">clients enregistrés</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mb-3">
                        <div class="card info-card h-100">
                            <div class="card-body d-flex align-items-center gap-3">
                                <div class="card-icon"><i class="bi bi-box-seam-fill"></i></div>
                                <div>
                                    <p class="card-title mb-1">Articles</p>
                                    <h6>{{ $total_stats['articles'] }}</h6>
                                    <small class="text-muted">articles en stock</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card h-100">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-bank me-2" style="color:#2563eb;"></i>Banques & Caisses
                        </h5>
                    </div>
                    <div class="card-body p-2" style="overflow-y:auto; max-height:340px;">

                        {{-- Banques --}}
                        @if($banques_soldes->count())
                            <div class="mb-2">
                                <small class="text-uppercase text-muted fw-bold px-1" style="font-size:0.7rem; letter-spacing:.05em;">
                                    <i class="bi bi-bank2 me-1"></i>Banques
                                </small>
                            </div>
                            @foreach($banques_soldes as $b)
                                <div class="rounded p-2 mb-2" style="background:#f0f7ff; border:1px solid #bfdbfe;">
                                    <div class="fw-semibold mb-1" style="font-size:0.82rem; color:#1e40af;">
                                        <i class="bi bi-building me-1"></i>{{ $b['designation'] }}
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        <div class="d-flex justify-content-between" style="font-size:0.75rem;">
                                            <span class="text-muted">Encaissé</span>
                                            <span class="text-success fw-semibold">{{ number_format($b['total_encaisse'], 0, ',', ' ') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between" style="font-size:0.75rem;">
                                            <span class="text-muted">Décaissé</span>
                                            <span class="text-danger fw-semibold">{{ number_format($b['total_decaisse'], 0, ',', ' ') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between" style="font-size:0.75rem;">
                                            <span class="text-muted">À recouvrir</span>
                                            <span class="fw-bold" style="color:#d97706;">{{ number_format($b['solde_recouvrir'], 0, ',', ' ') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        {{-- Caisses --}}
                        @if($caisses_soldes->count())
                            <div class="mb-2 mt-1">
                                <small class="text-uppercase text-muted fw-bold px-1" style="font-size:0.7rem; letter-spacing:.05em;">
                                    <i class="bi bi-cash-stack me-1"></i>Caisses
                                </small>
                            </div>
                            @foreach($caisses_soldes as $c)
                                <div class="rounded p-2 mb-2" style="background:#f0fdf4; border:1px solid #bbf7d0;">
                                    <div class="fw-semibold mb-1" style="font-size:0.82rem; color:#166534;">
                                        <i class="bi bi-safe me-1"></i>{{ $c['designation'] }}
                                    </div>
                                    <div class="d-flex flex-column gap-1">
                                        <div class="d-flex justify-content-between" style="font-size:0.75rem;">
                                            <span class="text-muted">Encaissé</span>
                                            <span class="text-success fw-semibold">{{ number_format($c['total_encaisse'], 0, ',', ' ') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between" style="font-size:0.75rem;">
                                            <span class="text-muted">Décaissé</span>
                                            <span class="text-danger fw-semibold">{{ number_format($c['total_decaisse'], 0, ',', ' ') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between" style="font-size:0.75rem;">
                                            <span class="text-muted">À recouvrir</span>
                                            <span class="fw-bold" style="color:#d97706;">{{ number_format($c['solde_recouvrir'], 0, ',', ' ') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        @if($banques_soldes->isEmpty() && $caisses_soldes->isEmpty())
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-inbox d-block mb-1" style="font-size:1.5rem;color:#bfdbfe;"></i>
                                Aucune banque ni caisse
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>

        {{-- ── Main Content ── --}}
        <div class="row g-4">

            {{-- Left Column --}}
            <div class="col-xl-8">

                {{-- Ventes Récentes --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-receipt me-2" style="color:#2563eb;"></i>Ventes Récentes
                        </h5>
                        <a href="{{ route('gestions_ventes.index') }}" class="btn btn-sm btn-outline-primary">
                            Voir tout <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Client</th>
                                        <th>Montant</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ventes_recentes as $vente)
                                        <tr>
                                            <td><span class="badge bg-primary">#{{ $vente->id }}</span></td>
                                            <td>{{ $vente->client->nom ?? 'Non spécifié' }}</td>
                                            <td><strong>{{ number_format($vente->montant_total, 0, ',', ' ') }}
                                                    FCFA</strong></td>
                                            <td><small
                                                    class="text-muted">{{ $vente->created_at->format('d/m/Y H:i') }}</small>
                                            </td>
                                            <td>
                                                <a href="{{ route('gestions_ventes.show', $vente->id) }}"
                                                    class="btn btn-success btn-sm">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox d-block mb-1"
                                                    style="font-size:1.5rem;color:#bfdbfe;"></i>
                                                Aucune vente récente
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Top Articles Vendus --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-trophy me-2" style="color:#2563eb;"></i>Top 5 Articles Vendus
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Article</th>
                                        <th class="text-center">Quantité</th>
                                        <th class="text-end">Montant Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($top_articles_ventes as $article)
                                        <tr>
                                            <td style="font-weight:600; color:#0f172a;">{{ $article->designation }}</td>
                                            <td class="text-center"><span
                                                    class="badge bg-primary">{{ $article->total_quantite }}</span></td>
                                            <td class="text-end" style="font-weight:600;">
                                                {{ number_format($article->total_montant, 0, ',', ' ') }} FCFA</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">Aucune vente</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Achats Récents --}}
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-bag-check me-2" style="color:#2563eb;"></i>Achats Récents
                        </h5>
                        <a href="{{ route('gestions_achats.index') }}" class="btn btn-sm btn-outline-primary">
                            Voir tout <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Fournisseur</th>
                                        <th class="text-end">Montant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($achats_recents as $achat)
                                        <tr>
                                            <td><span class="badge bg-secondary">#{{ $achat->id }}</span></td>
                                            <td>{{ $achat->fournisseur->nom ?? 'Non spécifié' }}</td>
                                            <td class="text-end" style="font-weight:600;">
                                                {{ number_format($achat->montant_total, 0, ',', ' ') }} FCFA</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">Aucun achat récent</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Right Column --}}
            <div class="col-xl-4">

                {{-- Résumé Aujourd'hui --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-sun me-2" style="color:#2563eb;"></i>Résumé d'Aujourd'hui
                        </h5>
                    </div>
                    <div class="card-body d-flex flex-column gap-3">
                        <div class="summary-stat">
                            <span class="value">{{ $today_stats['ventes_count'] }}</span>
                            <span class="label">Ventes du jour</span>
                        </div>
                        <div class="summary-stat">
                            <span class="value">{{ $today_stats['achats_count'] }}</span>
                            <span class="label">Achats du jour</span>
                        </div>
                        <div class="summary-stat">
                            <span class="value">{{ number_format($today_stats['encaissements'], 0, ',', ' ') }}</span>
                            <span class="label">Encaissements FCFA</span>
                        </div>
                    </div>
                </div>

                {{-- Stock Faible --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-exclamation-triangle me-2" style="color:#1d4ed8;"></i>Stock Faible
                        </h5>
                        @if ($stock_faible->count() > 0)
                            <span class="badge bg-danger">{{ $stock_faible->count() }}</span>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        @if ($stock_faible->count() > 0)
                            <div class="p-2" style="max-height:300px; overflow-y:auto;">
                                @foreach ($stock_faible as $article)
                                    <div class="d-flex justify-content-between align-items-center p-2 rounded mb-1"
                                        style="background:#f8fafc; border:1px solid #e2e8f0;">
                                        <div>
                                            <div style="font-size:0.85rem; font-weight:600; color:#0f172a;">
                                                {{ $article->designation }}</div>
                                            <small class="text-muted">{{ $article->depot->nom ?? 'N/A' }}</small>
                                        </div>
                                        <span
                                            class="badge bg-dark">{{ $article->quantite_disponible }}/{{ $article->quantite_minimale }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 text-center">
                                <i class="bi bi-check-circle-fill d-block mb-2"
                                    style="font-size:2rem; color:#2563eb;"></i>
                                <small class="text-muted">Tous les stocks sont normaux</small>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Top Articles Achetés --}}
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-graph-up me-2" style="color:#2563eb;"></i>Top 5 Articles Achetés
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Article</th>
                                        <th class="text-center">Qté</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($top_articles_achats as $article)
                                        <tr>
                                            <td style="font-size:0.875rem;">{{ $article->designation }}</td>
                                            <td class="text-center"><span
                                                    class="badge bg-info">{{ $article->total_quantite }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-3">Aucun achat</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

@endsection
