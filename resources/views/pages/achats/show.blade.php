@extends('layouts.master')

@section('content')
    <div class="pagetitle">
        <div class="d-flex justify-content-between align-items-center">
            <div class="mx-0">
                <h1>Détails de l'Achat {{ $achat->numero_achat }}</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('gestions_achats.index') }}">Achats</a></li>
                        <li class="breadcrumb-item active">{{ $achat->numero_achat }}</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('gestions_achats.index') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
                <a href="{{ route('achats.print', $achat->id) }}" class="btn btn-success btn-sm" target="_blank" title="Imprimer">
                    <i class="bi bi-printer"></i> Imprimer
                </a>
                <a href="{{ route('gestions_achats.edit', $achat->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Modifier
                </a>
                <form action="{{ route('gestions_achats.destroy', $achat->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet achat ? Le stock sera annulé.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <section class="section">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- Informations Générales -->
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Informations de l'Achat</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold" style="width: 40%;">Numéro Achat:</td>
                                            <td><span class="badge bg-primary fs-6">{{ $achat->numero_achat }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Date Achat:</td>
                                            <td>{{ $achat->date_achat->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Fournisseur:</td>
                                            <td>
                                                <strong>{{ $achat->fournisseur->raison_sociale ?? $achat->fournisseur->nom }}</strong>
                                                @if ($achat->fournisseur->telephone)
                                                    <br><small class="text-muted">
                                                        <i class="bi bi-telephone"></i>
                                                        {{ $achat->fournisseur->telephone }}
                                                    </small>
                                                @endif
                                            </td>
                                        </tr>
                                        @if ($achat->designation)
                                            <tr>
                                                <td class="fw-bold">Désignation:</td>
                                                <td>{{ $achat->designation }}</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold">Montant Total:</td>
                                            <td>
                                                <span class="fs-5 fw-bold text-success">
                                                    {{ number_format($achat->montant_total, 0, ',', ' ') }} FCFA
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Nb. articles:</td>
                                            <td>{{ $achat->details->count() }} ligne(s)</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Créé le:</td>
                                            <td>{{ $achat->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Détails des articles -->
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Articles Achetés</h5>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Article</th>
                                        <th>Dépôt</th>
                                        <th class="text-end">Quantité</th>
                                        <th class="text-end">Prix Unitaire</th>
                                        <th class="text-end">Prix Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($achat->details as $index => $detail)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <strong>{{ $detail->article->designation }}</strong>
                                                <br><small class="text-muted">{{ $detail->article->code }}</small>
                                            </td>
                                            <td>{{ $detail->depot->designation }}</td>
                                            <td class="text-end">{{ number_format($detail->quantite, 2, ',', ' ') }}</td>
                                            <td class="text-end">{{ number_format($detail->prix_unitaire, 0, ',', ' ') }}
                                                FCFA</td>
                                            <td class="text-end fw-bold">
                                                {{ number_format($detail->prix_total, 0, ',', ' ') }} FCFA</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Aucun article enregistré.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="5" class="text-end fw-bold">TOTAL</td>
                                        <td class="text-end fw-bold text-success fs-5">
                                            {{ number_format($achat->montant_total, 0, ',', ' ') }} FCFA
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
