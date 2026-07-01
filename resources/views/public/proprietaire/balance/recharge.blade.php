@extends('public.layouts.app')

@section('title', 'Recharger la balance')

@include('public.proprietaire.styles')
@push('styles')
<style>
    .balance-card { background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #fff; border-radius: 16px; padding: 1.25rem 1.5rem; margin-bottom: 1.5rem; }
    .balance-card .amount { font-size: 1.5rem; font-weight: 700; }
    .operateur-card { cursor: pointer; border: 2px solid #e5e7eb; border-radius: 12px; padding: 1rem; text-align: center; transition: all 0.2s; }
    .operateur-card:hover, .operateur-card.selected { border-color: #059669; background: #f0fdf4; }
</style>
@endpush

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <h1 class="h4 mb-4"><i class="fas fa-wallet"></i> Recharger la balance</h1>

            @php $modeleEco = $admin->modele_economique ?? 'commission_prepayee'; @endphp
            <div class="balance-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    @if($modeleEco === 'paiement_client')
                        <div class="small opacity-90">Balance paiement client (principale)</div>
                        <div class="amount">{{ number_format($admin->balance_paiement_client ?? 0, 0, ',', ' ') }} FCFA</div>
                        <div class="small opacity-75 mt-1">Balance recharge : {{ number_format($balance ?? 0, 0, ',', ' ') }} FCFA</div>
                    @else
                        <div class="small opacity-90">Balance recharge (principale)</div>
                        <div class="amount">{{ number_format($balance ?? 0, 0, ',', ' ') }} FCFA</div>
                        <div class="small opacity-75 mt-1">Balance paiement client : {{ number_format($admin->balance_paiement_client ?? 0, 0, ',', ' ') }} FCFA</div>
                    @endif
                </div>
                <a href="{{ route('public.user.proprietaire.balance.history') }}" class="btn btn-light btn-sm">Historique</a>
            </div>
            @if($modeleEco === 'paiement_client')
            <p class="small text-muted mb-3"><i class="fas fa-info-circle"></i> Modèle <strong>Paiement client</strong> : la balance principale reçoit les paiements des clients (location moins commission). La balance recharge sert si vous publiez des annonces avec le modèle commission prépayée.</p>
            @endif

            @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if(session('info'))<div class="alert alert-info alert-dismissible fade show">{{ session('info') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

            <div class="proprio-section">
                <div class="proprio-section-header"><h2 class="mb-0">Rechargement Mobile Money</h2></div>
                <div class="p-4">
                    <p class="small text-muted mb-3">Vous serez redirigé vers la plateforme de paiement Jeko Africa pour finaliser le paiement.</p>
                    <form method="POST" action="{{ route('public.user.proprietaire.balance.recharge.process') }}" id="rechargeForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Montant (FCFA) *</label>
                            <input type="number" name="montant" id="montant" class="form-control" value="{{ old('montant') }}" min="{{ $minAmount }}" max="{{ $maxAmount }}" step="1000" placeholder="Ex: 5000" required>
                            <small class="text-muted">Min. {{ number_format($minAmount, 0, ',', ' ') }} — Max. {{ number_format($maxAmount, 0, ',', ' ') }} FCFA</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Opérateur *</label>
                            <div class="row g-2">
                                @foreach(['wave' => 'Wave', 'orange' => 'Orange Money', 'mtn' => 'MTN', 'moov' => 'Moov', 'djamo' => 'Djamo'] as $code => $label)
                                    <div class="col-6 col-md-4">
                                        <div class="operateur-card" data-value="{{ $code }}" onclick="selectOperateur('{{ $code }}')">
                                            <input type="radio" name="operateur" value="{{ $code }}" id="op-{{ $code }}" class="d-none" required>
                                            <span>{{ $label }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Numéro mobile *</label>
                            <input type="tel" name="numero_mobile" id="numero_mobile" class="form-control" value="{{ old('numero_mobile') }}" placeholder="8 à 10 chiffres" pattern="[0-9]{8,10}" maxlength="10" required>
                        </div>
                        <button type="submit" class="btn btn-success" id="btnSubmit">
                            <i class="fas fa-credit-card"></i> Confirmer le rechargement
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
@push('scripts')
<script>
function selectOperateur(code) {
    document.querySelectorAll('.operateur-card').forEach(function(c) { c.classList.remove('selected'); });
    var card = document.querySelector('.operateur-card[data-value="' + code + '"]');
    if (card) card.classList.add('selected');
    document.getElementById('op-' + code).checked = true;
}
document.getElementById('rechargeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var montant = parseInt(document.getElementById('montant').value, 10);
    var min = {{ $minAmount }}, max = {{ $maxAmount }};
    if (isNaN(montant) || montant < min || montant > max) { alert('Montant invalide.'); return; }
    if (!document.querySelector('input[name="operateur"]:checked')) { alert('Choisissez un opérateur.'); return; }
    var tel = document.getElementById('numero_mobile').value.replace(/\D/g, '');
    if (tel.length < 8 || tel.length > 10) { alert('Numéro mobile invalide (8-10 chiffres).'); return; }
    var btn = document.getElementById('btnSubmit');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement...';
    var formData = new FormData(this);
    fetch(this.action, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success && data.redirect_url) {
                window.open(data.redirect_url, '_blank');
                alert('Page de paiement ouverte dans un nouvel onglet. Après avoir terminé le paiement, vous serez redirigé ici pour voir votre nouvelle balance.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-credit-card"></i> Confirmer le rechargement';
            } else {
                alert(data.message || 'Erreur.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-credit-card"></i> Confirmer le rechargement';
            }
        })
        .catch(function() {
            alert('Erreur réseau.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-credit-card"></i> Confirmer le rechargement';
        });
});
</script>
@endpush
@endsection
