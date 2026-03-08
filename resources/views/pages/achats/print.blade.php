<!DOCTYPE html>
<html lang="fr">

<head>
    @include('pages.encaissements.style')
    <title>SAFRECO | Bon d'Achat {{ $achat->numero_achat }}</title>
</head>

<body>
    <div class="print-container">
        <!-- Boutons d'impression (cachés à l'impression) -->
        <div class="print-buttons no-print">
            <button class="btn-print" onclick="window.print()">
                <i class="bi bi-printer"></i> Imprimer
            </button>
            <a href="{{ route('gestions_achats.show', $achat->id) }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>

        @php
            $entete = \App\Models\Entete::first();
        @endphp

        <!-- En-tête -->
        <div class="header">
            @if ($entete && $entete->logo)
                <div class="header-logo">
                    <img src="{{ asset('storage/' . $entete->logo) }}" alt="Logo">
                </div>
            @endif

            <div class="header-info">
                <div class="header-title">{{ $entete->titre ?? 'SAFRECO-GSM' }}</div>
                @if ($entete && $entete->sous_titre)
                    <div class="header-subtitle">{{ $entete->sous_titre }}</div>
                @endif
                <div class="header-contact">
                    @if ($entete && $entete->telephone)
                        <div class="header-contact-item">
                            <span>☎ {{ $entete->telephone }}</span>
                        </div>
                    @endif
                    @if ($entete && $entete->email)
                        <div class="header-contact-item">
                            <span>✉ {{ $entete->email }}</span>
                        </div>
                    @endif
                    @if ($entete && $entete->adresse)
                        <div class="header-contact-item">
                            <span>📍 {{ $entete->adresse }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="header-receipt">
                <div class="header-receipt-no">BON D'ACHAT</div>
                <div class="header-receipt-id">{{ $achat->numero_achat }}</div>
                <div class="receipt-date">{{ $achat->date_achat->format('d/m/Y') }}</div>
            </div>
        </div>

        <!-- Informations de l'achat -->
        <div class="info-section">
            <div class="two-columns">
                <div class="column">
                    <div class="info-section-title">Informations Achat</div>
                    <div class="info-row">
                        <span class="info-label">N° Achat :</span>
                        <span class="info-value"><strong>{{ $achat->numero_achat }}</strong></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date Achat :</span>
                        <span class="info-value">{{ $achat->date_achat->format('d/m/Y') }}</span>
                    </div>
                    @if ($achat->designation)
                        <div class="info-row">
                            <span class="info-label">Désignation :</span>
                            <span class="info-value">{{ $achat->designation }}</span>
                        </div>
                    @endif
                </div>
                <div class="column">
                    <div class="info-section-title">Fournisseur</div>
                    <div class="info-row">
                        <span class="info-label">Nom :</span>
                        <span class="info-value">
                            <strong>{{ $achat->fournisseur->raison_sociale ?? $achat->fournisseur->nom }}</strong>
                        </span>
                    </div>
                    @if ($achat->fournisseur->telephone)
                        <div class="info-row">
                            <span class="info-label">Téléphone :</span>
                            <span class="info-value">{{ $achat->fournisseur->telephone }}</span>
                        </div>
                    @endif
                    @if ($achat->fournisseur->email)
                        <div class="info-row">
                            <span class="info-label">Email :</span>
                            <span class="info-value">{{ $achat->fournisseur->email }}</span>
                        </div>
                    @endif
                    @if ($achat->fournisseur->adresse)
                        <div class="info-row">
                            <span class="info-label">Adresse :</span>
                            <span class="info-value">{{ $achat->fournisseur->adresse }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Tableau des articles -->
        @if ($achat->details && count($achat->details) > 0)
            <div style="margin-top: 10px;">
                <div class="info-section-title">Articles Achetés</div>
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 5%; text-align: center;">#</th>
                            <th style="width: 10%;">Code</th>
                            <th style="width: 30%;">Désignation</th>
                            <th style="width: 15%; text-align: center;">Dépôt</th>
                            <th style="width: 10%; text-align: center;">Quantité</th>
                            <th style="width: 15%; text-align: right;">Prix Unitaire</th>
                            <th style="width: 15%; text-align: right;">Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($achat->details as $index => $detail)
                            <tr>
                                <td style="text-align: center;">{{ $index + 1 }}</td>
                                <td>{{ $detail->article->code ?? 'N/A' }}</td>
                                <td>{{ $detail->article->designation ?? 'N/A' }}</td>
                                <td style="text-align: center;">{{ $detail->depot->designation ?? 'N/A' }}</td>
                                <td style="text-align: center;">{{ number_format($detail->quantite, 2, ',', ' ') }}</td>
                                <td style="text-align: right;">{{ number_format($detail->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                                <td style="text-align: right; font-weight: 600;">{{ number_format($detail->prix_total, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" style="text-align: right; font-weight: 700; border-top: 2px solid #000; padding: 12px;">
                                MONTANT TOTAL :
                            </td>
                            <td style="text-align: right; font-weight: 700; border-top: 2px solid #000; padding: 12px; color: #1a3a6b;">
                                {{ number_format($achat->montant_total, 0, ',', ' ') }} FCFA
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif

        <!-- Résumé montant -->
        <div class="amount-section">
            <div class="amount-row">
                <span class="amount-label">Nombre de lignes :</span>
                <span class="amount-value">{{ $achat->details->count() }} article(s)</span>
            </div>
            <div class="amount-row total">
                <span class="amount-label">MONTANT TOTAL :</span>
                <span class="amount-value" style="color: #1a3a6b; font-size: 18px;">
                    {{ number_format($achat->montant_total, 0, ',', ' ') }} FCFA
                </span>
            </div>
        </div>

        <!-- Signatures -->
        <div class="signature-section">
            <div class="signature-box">
                <strong>Signature Responsable</strong>
                <div style="margin-top: 40px;">_________________</div>
            </div>
            <div class="signature-box">
                <strong>Signature Fournisseur</strong>
                <div style="margin-top: 40px;">_________________</div>
            </div>
        </div>

        <!-- Pied de page -->
        <div class="footer">
            <p>
                Ce bon d'achat a été généré le {{ now()->format('d/m/Y à H:i:s') }} par le système de gestion SAFRECO-GSM.
            </p>
            <p style="margin-top: 10px;">
                <strong>Merci de conserver ce document à titre de justificatif.</strong>
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.location.hash === '#print') {
                window.print();
            }
        });
    </script>
</body>

</html>
