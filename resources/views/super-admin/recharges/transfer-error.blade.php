@include('super-admin.layouts.header')

<div class="container-fluid">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card shadow border-danger">
                <div class="card-body text-center py-5">
                    <div class="text-danger mb-3">
                        <i class="fas fa-exclamation-circle fa-4x"></i>
                    </div>
                    <h4 class="text-danger font-weight-bold">Échec du virement</h4>
                    <p class="text-muted mb-4">{{ $message ?? 'Le virement a échoué ou a été annulé.' }}</p>
                    @if($transaction)
                        <a href="{{ route('super-admin.recharges.show', $transaction) }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Retour à la transaction
                        </a>
                    @else
                        <a href="{{ route('super-admin.paiements-clients.index') }}" class="btn btn-primary">
                            <i class="fas fa-list"></i> Voir les paiements clients
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
