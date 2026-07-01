@include('super-admin.layouts.header')

<div class="container-fluid">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card shadow border-success">
                <div class="card-body text-center py-5">
                    <div class="text-success mb-3">
                        <i class="fas fa-check-circle fa-4x"></i>
                    </div>
                    <h4 class="text-success font-weight-bold">Virement effectué</h4>
                    <p class="text-muted mb-4">Le virement Jeko a été initié avec succès. Le bénéficiaire recevra les fonds selon le délai de l'opérateur.</p>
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
