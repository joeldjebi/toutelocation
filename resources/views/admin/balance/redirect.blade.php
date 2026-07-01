@include('admin.layouts.header')

<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-md-6 text-center">
            <div class="card shadow">
                <div class="card-body p-5">
                    <!-- État initial : Ouverture du paiement -->
                    <div id="opening-state" class="mb-4">
                        <i class="fas fa-external-link-alt fa-3x text-primary mb-3"></i>
                        <h3 class="mb-3">Redirection vers le paiement</h3>
                        <p class="text-muted">Vous allez être redirigé vers la page de paiement Jeko dans un nouvel onglet.</p>

                        <div class="mb-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Chargement...</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <a href="{{ $redirect_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-primary btn-lg"
                               id="payment-link">
                                <i class="fas fa-credit-card"></i> Ouvrir la page de paiement Jeko
                            </a>
                        </div>
                    </div>

                    <!-- État : Paiement en attente -->
                    <div id="pending-state" class="mb-4 d-none">
                        <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                        <h3 class="mb-3">Paiement en attente</h3>
                        <p class="text-muted">Votre paiement est en cours de traitement. Veuillez patienter...</p>

                        <div class="mb-4">
                            <div class="spinner-border text-warning" role="status">
                                <span class="sr-only">En attente...</span>
                            </div>
                        </div>

                        <div class="progress mb-3" style="height: 6px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning"
                                 role="progressbar"
                                 style="width: 100%"></div>
                        </div>

                        <p class="text-muted small">
                            <i class="fas fa-info-circle"></i> La vérification se fait automatiquement. Ne fermez pas cette page.
                        </p>
                    </div>

                    <!-- État : Erreur -->
                    <div id="error-state" class="mb-4 d-none">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                        <h3 class="mb-3 text-danger">Paiement échoué</h3>
                        <p class="text-muted">Le paiement n'a pas pu être validé.</p>

                        <div class="mb-4">
                            <a href="{{ route('admin.balance.recharge') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Retour au formulaire
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const transactionId = {{ $transaction_id }};
    const checkStatusUrl = '{{ route("admin.balance.transaction.status", ["transactionId" => $transaction_id]) }}';
    let checkInterval = null;
    let checkCount = 0;
    const maxChecks = 60; // Maximum 60 vérifications (5 minutes à 5 secondes d'intervalle)
    const initialDelay = 3000; // Attendre 3 secondes avant de commencer à vérifier
    const checkIntervalTime = 5000; // Vérifier toutes les 5 secondes

    // Ouvrir automatiquement dans un nouvel onglet
    document.addEventListener('DOMContentLoaded', function() {
        const link = document.getElementById('payment-link');

        // Essayer d'ouvrir automatiquement
        setTimeout(function() {
            if (link) {
                link.click();
                console.log('Lien de paiement cliqué automatiquement');

                // Après avoir ouvert le lien, attendre un peu puis commencer à vérifier le statut
                setTimeout(function() {
                    showPendingState();
                    startStatusCheck();
                }, initialDelay);
            }
        }, 500);
    });

    function showPendingState() {
        document.getElementById('opening-state').classList.add('d-none');
        document.getElementById('pending-state').classList.remove('d-none');
    }

    function showErrorState() {
        document.getElementById('opening-state').classList.add('d-none');
        document.getElementById('pending-state').classList.add('d-none');
        document.getElementById('error-state').classList.remove('d-none');

        if (checkInterval) {
            clearInterval(checkInterval);
        }
    }

    function startStatusCheck() {
        console.log('=== DÉMARRAGE DE LA VÉRIFICATION DU STATUT ===');

        // Vérifier immédiatement une première fois
        checkPaymentStatus();

        // Puis vérifier périodiquement
        checkInterval = setInterval(function() {
            checkPaymentStatus();
        }, checkIntervalTime);
    }

    function checkPaymentStatus() {
        checkCount++;

        if (checkCount > maxChecks) {
            console.log('Nombre maximum de vérifications atteint');
            clearInterval(checkInterval);
            showErrorState();
            return;
        }

        console.log(`=== VÉRIFICATION DU STATUT #${checkCount} ===`);

        fetch(checkStatusUrl, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur HTTP: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('Statut reçu:', data);

            if (data.status === 'completed' || data.jeko_status === 'success') {
                // Paiement réussi, rediriger vers la page de succès
                console.log('=== PAIEMENT RÉUSSI, REDIRECTION ===');
                clearInterval(checkInterval);

                // Rediriger vers la page de succès avec les paramètres
                const reference = data.transaction.reference || '';
                const paymentId = '{{ $jeko_payment_id ?? "" }}';
                let successUrl = '{{ route("admin.balance.payment.success") }}';
                if (reference) {
                    successUrl += '?reference=' + reference;
                    if (paymentId) {
                        successUrl += '&payment_id=' + paymentId;
                    }
                } else if (paymentId) {
                    successUrl += '?payment_id=' + paymentId;
                }
                window.location.href = successUrl;
            } else if (data.status === 'failed' || data.jeko_status === 'error' || data.jeko_status === 'failed') {
                // Paiement échoué
                console.log('=== PAIEMENT ÉCHOUÉ ===');
                clearInterval(checkInterval);
                showErrorState();
            } else if (data.status === 'pending' || data.jeko_status === 'pending') {
                // Toujours en attente, continuer à vérifier
                console.log('Paiement toujours en attente...');
            }
        })
        .catch(error => {
            console.error('Erreur lors de la vérification du statut:', error);
            // Ne pas arrêter la vérification en cas d'erreur, continuer à essayer
        });
    }
</script>

@include('admin.layouts.footer')
