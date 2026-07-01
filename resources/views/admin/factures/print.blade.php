<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facture {{ $facture->numero_facture }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 14px; color: #2d3748; line-height: 1.5; padding: 2rem; }
        .invoice-content { }
        @media print {
            @page { margin: 25mm; }
            body { padding: 0 !important; margin: 0 !important; }
            .no-print { display: none !important; }
            .invoice-content {
                padding: 25mm !important;
                margin: 0 !important;
                min-height: 100vh;
            }
        }
        .invoice-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 3px solid #d71514; }
        .logo { max-height: 70px; width: auto; object-fit: contain; }
        .invoice-title { text-align: right; }
        .invoice-title h1 { font-size: 1.75rem; color: #d71514; margin-bottom: 0.25rem; }
        .invoice-title .numero { font-size: 1rem; color: #4a5568; font-weight: 600; }
        .section { margin-bottom: 1.5rem; }
        .section-title { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: #718096; margin-bottom: 0.5rem; font-weight: 600; }
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 0.35rem 0; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        .info-table .label { color: #718096; width: 40%; }
        .info-table .value { font-weight: 500; color: #2d3748; }
        .total-block { margin-top: 1.5rem; padding: 1rem 1.25rem; background: #f7fafc; border-radius: 8px; border: 2px solid #d71514; }
        .total-row { display: flex; justify-content: space-between; align-items: center; font-size: 1.25rem; font-weight: 700; color: #2d3748; }
        .total-row .amount { color: #d71514; font-size: 1.5rem; }
        .statut-badge { display: inline-block; padding: 0.35rem 0.75rem; border-radius: 6px; font-size: 0.8125rem; font-weight: 600; margin-top: 0.5rem; }
        .statut-en_attente { background: #fef3c7; color: #92400e; }
        .statut-payee { background: #d1fae5; color: #065f46; }
        .statut-annulee { background: #fee2e2; color: #991b1b; }
        .statut-rembourse { background: #e0e7ff; color: #3730a3; }
        .footer-print { margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #e2e8f0; font-size: 0.8125rem; color: #718096; text-align: center; }
        .btn-print { display: inline-block; padding: 0.75rem 1.5rem; background: #d71514; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; margin-bottom: 1.5rem; }
        .btn-print:hover { background: #b81211; }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center;">
        <button type="button" class="btn-print" onclick="window.print();">
            Imprimer / Enregistrer en PDF
        </button>
    </div>

    <div class="invoice-content">
    <div class="invoice-header">
        <div>
            <img src="{{ asset('images/toutelocation.png') }}" alt="Toute Location" class="logo">
            <p style="margin-top: 0.5rem; font-size: 0.875rem; color: #718096;">Plateforme de location d'objets</p>
        </div>
        <div class="invoice-title">
            <h1>FACTURE</h1>
            <p class="numero">{{ $facture->numero_facture }}</p>
            <span class="statut-badge statut-{{ $facture->statut }}">
                @if($facture->statut == 'en_attente') En attente
                @elseif($facture->statut == 'payee') Payée
                @elseif($facture->statut == 'annulee') Annulée
                @else Remboursée
                @endif
            </span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Client</div>
        <table class="info-table">
            <tr><td class="label">Nom</td><td class="value">
                @if($facture->reservation->user)
                    {{ $facture->reservation->user->nom }} {{ $facture->reservation->user->prenoms }}
                @else
                    {{ $facture->reservation->nom }} {{ $facture->reservation->prenoms }}
                @endif
                @if($facture->reservation->admin)
                    <span style="font-size: 0.75rem; color: #718096;"> (Loueur client)</span>
                @endif
            </td></tr>
            <tr><td class="label">Email</td><td class="value">{{ $facture->reservation->email }}</td></tr>
            <tr><td class="label">Téléphone</td><td class="value">{{ $facture->reservation->telephone }}</td></tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Informations facture</div>
        <table class="info-table">
            <tr><td class="label">Date de facture</td><td class="value">{{ $facture->date_facture->format('d/m/Y') }}</td></tr>
            @if($facture->date_paiement)
            <tr><td class="label">Date de paiement</td><td class="value">{{ $facture->date_paiement->format('d/m/Y') }}</td></tr>
            @endif
            @if($facture->mode_paiement)
            <tr><td class="label">Mode de paiement</td><td class="value">{{ ucfirst($facture->mode_paiement) }}</td></tr>
            @endif
        </table>
    </div>

    <div class="section">
        <div class="section-title">Détails de la location</div>
        <table class="info-table">
            <tr><td class="label">Objet</td><td class="value">{{ $facture->reservation->objet->nom }}</td></tr>
            @if($facture->reservation->objet->categorie)
            <tr><td class="label">Catégorie</td><td class="value">{{ $facture->reservation->objet->categorie->nom }}</td></tr>
            @endif
            <tr><td class="label">Période</td><td class="value">{{ $facture->reservation->date_debut->format('d/m/Y') }} – {{ $facture->reservation->date_fin->format('d/m/Y') }}</td></tr>
            <tr><td class="label">Durée</td><td class="value">{{ $facture->reservation->date_debut->diffInDays($facture->reservation->date_fin) + 1 }} jour(s)</td></tr>
            <tr><td class="label">Caution (objet)</td><td class="value">{{ number_format($facture->reservation->objet->prix_caution ?? 0, 0, ',', ' ') }} XOF</td></tr>
        </table>
    </div>

    @if($facture->reservation->objet->admin)
    <div class="section">
        <div class="section-title">Propriétaire de l'objet</div>
        <table class="info-table">
            <tr><td class="label">Nom</td><td class="value">{{ $facture->reservation->objet->admin->prenoms }} {{ $facture->reservation->objet->admin->nom }}</td></tr>
            @if($facture->reservation->objet->admin->nom_structure)
            <tr><td class="label">Structure</td><td class="value">{{ $facture->reservation->objet->admin->nom_structure }}</td></tr>
            @endif
            <tr><td class="label">Email</td><td class="value">{{ $facture->reservation->objet->admin->email }}</td></tr>
            <tr><td class="label">Téléphone</td><td class="value">{{ $facture->reservation->objet->admin->mobile ?? '—' }}</td></tr>
            @if($facture->reservation->objet->admin->adresse)
            <tr><td class="label">Adresse</td><td class="value">{{ $facture->reservation->objet->admin->adresse }}</td></tr>
            @endif
        </table>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Détails financiers</div>
        <table class="info-table">
            <tr><td class="label">Montant location</td><td class="value">{{ number_format($facture->montant_location, 0, ',', ' ') }} XOF</td></tr>
            @if($facture->montant_caution > 0)
            <tr><td class="label">Caution</td><td class="value">{{ number_format($facture->montant_caution, 0, ',', ' ') }} XOF</td></tr>
            @endif
            @if($facture->tva > 0)
            <tr><td class="label">TVA ({{ $facture->tva }}%)</td><td class="value">{{ number_format($facture->montant_tva, 0, ',', ' ') }} XOF</td></tr>
            @endif
        </table>
    </div>

    <div class="total-block">
        <div class="total-row">
            <span>Total à payer</span>
            <span class="amount">{{ number_format($facture->montant_total, 0, ',', ' ') }} XOF</span>
        </div>
    </div>

    @if($facture->notes)
    <div class="section" style="margin-top: 1.5rem;">
        <div class="section-title">Notes</div>
        <p style="color: #4a5568;">{{ $facture->notes }}</p>
    </div>
    @endif

    <div class="footer-print">
        Document généré le {{ now()->format('d/m/Y à H:i') }} — Toute Location
    </div>
    </div>

    <script>
        document.querySelector('.btn-print') && document.querySelector('.btn-print').addEventListener('click', function() { window.print(); });
    </script>
</body>
</html>
