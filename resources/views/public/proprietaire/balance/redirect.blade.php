@extends('public.layouts.app')

@section('title', 'Paiement en cours')

@include('public.proprietaire.styles')

@section('content')
<div class="container">
    <div class="proprio-with-sidebar">
        @include('public.proprietaire.layout')
        <main class="proprio-main">
            <div class="proprio-section text-center py-5">
                <i class="fas fa-external-link-alt fa-3x text-primary mb-3"></i>
                <h2 class="h5 mb-2">Redirection vers le paiement</h2>
                <p class="text-muted mb-4">Cliquez sur le bouton ci-dessous pour ouvrir la page de paiement Jeko.</p>
                <a href="{{ $redirect_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-lg" id="payment-link">
                    <i class="fas fa-credit-card"></i> Ouvrir la page de paiement
                </a>
                <p class="mt-4 small text-muted">Après avoir effectué le paiement, vous serez redirigé automatiquement vers votre espace.</p>
                <a href="{{ route('public.user.proprietaire.balance.recharge') }}" class="btn btn-outline-secondary mt-2">Retour au rechargement</a>
            </div>
        </main>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var link = document.getElementById('payment-link');
    if (link) setTimeout(function() { link.click(); }, 500);
});
</script>
@endsection
