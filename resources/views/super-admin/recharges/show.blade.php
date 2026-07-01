@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-wallet"></i> Détails de la transaction</h1>
    <div>
        @if($transaction->jeko_payment_id)
        <form action="{{ route('super-admin.recharges.checkStatus', $transaction) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-warning mr-2">
                <i class="fas fa-sync-alt"></i> Vérifier le statut Jeko
            </button>
        </form>
        @endif
        <a href="{{ ($transaction->type ?? null) === 'paiement_reservation' ? route('super-admin.paiements-clients.index') : route('super-admin.recharges.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
@endif
@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show">{{ session('info') }}<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
@endif

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations de la transaction</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Type :</strong></p>
                        <p>
                            @if(($transaction->type ?? null) === 'paiement_reservation')
                                <span class="badge badge-info">Paiement client (modèle 2)</span>
                            @else
                                <span class="badge badge-secondary">Recharge balance</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>ID Transaction :</strong></p>
                        <p>#{{ $transaction->id }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Référence :</strong></p>
                        <p><code>{{ $transaction->reference }}</code></p>
                    </div>
                </div>
                @if($transaction->reservation)
                <div class="row mb-3">
                    <div class="col-md-12">
                        <p><strong>Réservation :</strong> #{{ $transaction->reservation->id }}
                            @if($transaction->reservation->objet)
                                – {{ $transaction->reservation->objet->nom }}
                            @endif
                            @if($transaction->reservation->paye)
                                <span class="badge badge-success">Payée</span>
                            @endif
                            @if($transaction->reservation->cloturee_at)
                                <span class="badge badge-secondary">Clôturée le {{ $transaction->reservation->cloturee_at->format('d/m/Y') }}</span>
                            @endif
                        </p>
                    </div>
                </div>
                @endif

                @if(($transaction->type ?? null) === 'paiement_reservation' && $montantLocation !== null)
                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="font-weight-bold text-dark border-bottom pb-2">Détails des montants</h6>
                        <table class="table table-sm table-bordered">
                            <tr>
                                <td><strong>Montant location</strong></td>
                                <td class="text-right">{{ number_format($montantLocation ?? 0, 0, ',', ' ') }} XOF</td>
                            </tr>
                            <tr>
                                <td><strong>Montant caution</strong></td>
                                <td class="text-right">{{ number_format($montantCaution ?? 0, 0, ',', ' ') }} XOF</td>
                            </tr>
                            <tr>
                                <td><strong>Commission plateforme</strong></td>
                                <td class="text-right">- {{ number_format($commission ?? 0, 0, ',', ' ') }} XOF</td>
                            </tr>
                            <tr class="table-success">
                                <td><strong>Montant à reverser au loueur</strong></td>
                                <td class="text-right">{{ number_format($montantLoueur ?? 0, 0, ',', ' ') }} XOF</td>
                            </tr>
                            <tr>
                                <td><strong>Total payé par le client</strong></td>
                                <td class="text-right">{{ number_format($transaction->amount, 0, ',', ' ') }} XOF</td>
                            </tr>
                        </table>
                    </div>
                </div>
                @endif

                @if($transaction->reservation && ($transaction->type ?? null) === 'paiement_reservation')
                @php $r = $transaction->reservation; @endphp
                <div class="row mb-3">
                    <div class="col-md-12">
                        <h6 class="font-weight-bold text-dark border-bottom pb-2">Réception, livraison et confirmation</h6>
                        <p class="mb-2"><strong>Réception de l'objet par le client</strong></p>
                        @if($r->photo_reception)
                            <p class="mb-1"><a href="{{ asset($r->photo_reception) }}" target="_blank" rel="noopener"><img src="{{ asset($r->photo_reception) }}" alt="Réception" class="img-fluid rounded border" style="max-height: 120px;"></a></p>
                            @if($r->commentaire_reception)
                                <p class="small text-muted mb-2">{{ $r->commentaire_reception }}</p>
                            @endif
                        @else
                            <p class="text-muted small mb-2">— Non renseigné</p>
                        @endif
                        <p class="mb-2"><strong>Livraison de l'objet</strong></p>
                        <p class="small text-muted mb-2">— Gérée par le loueur / pas de suivi dédié</p>
                        <p class="mb-2"><strong>Confirmation de réception de l'objet par le loueur</strong></p>
                        <p>
                            @if($r->loueur_confirme_reception)
                                <span class="badge badge-success">Oui</span> (objet reçu intact)
                            @else
                                <span class="badge badge-warning">Non</span>
                            @endif
                        </p>
                        @if($r->reversement_loueur_at)
                            <p class="mb-1 small"><strong>Reversement au loueur :</strong> effectué le {{ $r->reversement_loueur_at->format('d/m/Y à H:i') }}</p>
                        @endif
                        @if($r->caution_restituée_at)
                            <p class="mb-1 small"><strong>Caution restituée (marquage) :</strong> le {{ $r->caution_restituée_at->format('d/m/Y à H:i') }}</p>
                        @endif
                        @if($r->reversementOperations && $r->reversementOperations->isNotEmpty())
                            <p class="mb-1 small"><strong>Virements enregistrés :</strong></p>
                            <ul class="small mb-0 pl-3 list-unstyled">
                                @foreach($r->reversementOperations as $op)
                                    <li class="mb-2 pb-2 border-bottom border-light">
                                        @php
                                            $labelType = $op->type === 'location' ? 'Location → loueur' : 'Caution → client';
                                            $jekoStatus = $op->jeko_response['status'] ?? $op->jeko_response['transaction']['status'] ?? null;
                                            $executedAt = $op->jeko_response['transaction']['executedAt'] ?? null;
                                            $badge = $jekoStatus === 'success' ? 'success' : ($jekoStatus === 'pending' ? 'warning' : ($jekoStatus ? 'secondary' : 'light'));
                                        @endphp

                                        <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.5rem;">
                                            <div>
                                                <strong>{{ $labelType }}</strong>
                                                — {{ number_format($op->montant, 0, ',', ' ') }} FCFA
                                                <span class="text-muted">vers</span> {{ $op->numero }} ({{ $op->operateur }})
                                                <span class="text-muted">•</span> {{ $op->created_at->format('d/m/Y H:i') }}
                                                @if($executedAt)
                                                    <br><span class="text-muted">Exécuté :</span> {{ \Carbon\Carbon::parse($executedAt)->format('d/m/Y H:i') }}
                                                @endif
                                            </div>
                                            <div class="text-nowrap">
                                                @if($jekoStatus)
                                                    <span class="badge badge-{{ $badge }}">{{ $jekoStatus }}</span>
                                                @endif
                                                @if($op->jeko_transfer_id)
                                                    <span class="ml-1 text-muted">ID Jeko :</span> <code class="small">{{ $op->jeko_transfer_id }}</code>
                                                @endif
                                                @if($op->jeko_transfer_id)
                                                    <form action="{{ route('super-admin.recharges.reversementCheckStatus', [$transaction, $op]) }}" method="POST" class="d-inline ml-1" onsubmit="return confirm('Vérifier le statut auprès de Jeko ?');">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-warning py-0">
                                                            <i class="fas fa-sync-alt"></i> Vérifier
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>

                                        <details class="mt-2">
                                            <summary class="text-muted" style="cursor: pointer;">Détails techniques (payload + réponse)</summary>
                                            @if(!empty($op->jeko_request))
                                                <div class="mt-2">
                                                    <div class="text-muted small mb-1"><strong>Payload envoyé (jeko_request)</strong></div>
                                                    <pre class="bg-light p-2 rounded border small mb-2">{{ json_encode($op->jeko_request, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            @endif
                                            @if(!empty($op->jeko_response))
                                                <div class="mt-2">
                                                    <div class="text-muted small mb-1"><strong>Réponse API (jeko_response)</strong></div>
                                                    <pre class="bg-light p-2 rounded border small mb-0">{{ json_encode($op->jeko_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            @endif
                                        </details>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Montant total :</strong></p>
                        <p class="h4 text-primary">{{ number_format($transaction->amount, 0, ',', ' ') }} XOF</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Statut du paiement :</strong></p>
                        <p>
                            @if($transaction->status == 'completed')
                                <span class="badge badge-success badge-lg">Complétée</span>
                            @elseif($transaction->status == 'pending')
                                <span class="badge badge-warning badge-lg">En attente</span>
                            @elseif($transaction->status == 'failed')
                                <span class="badge badge-danger badge-lg">Échouée</span>
                            @else
                                <span class="badge badge-secondary badge-lg">{{ ucfirst($transaction->status) }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Méthode de paiement utilisée :</strong></p>
                        <p>
                            @if($transaction->payment_method == 'wave')
                                <span class="badge badge-info">Wave</span>
                            @elseif($transaction->payment_method == 'mtn')
                                <span class="badge badge-primary">MTN</span>
                            @elseif($transaction->payment_method == 'moov')
                                <span class="badge badge-success">Moov</span>
                            @elseif($transaction->payment_method == 'djamo')
                                <span class="badge badge-warning">Djamo</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($transaction->payment_method) }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Numéro mobile :</strong></p>
                        <p>{{ $transaction->numero_mobile ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Date de création :</strong></p>
                        <p>{{ $transaction->created_at->format('d/m/Y à H:i:s') }}</p>
                    </div>
                    @if($transaction->completed_at)
                    <div class="col-md-6">
                        <p><strong>Date de complétion :</strong></p>
                        <p>{{ $transaction->completed_at->format('d/m/Y à H:i:s') }}</p>
                    </div>
                    @endif
                </div>

                @if($transaction->jeko_payment_id)
                <div class="row mb-3">
                    <div class="col-md-12">
                        <p><strong>ID Paiement Jeko :</strong></p>
                        <p><code>{{ $transaction->jeko_payment_id }}</code></p>
                    </div>
                </div>
                @endif

                @if($transaction->error_reason)
                <div class="row mb-3">
                    <div class="col-md-12">
                        <p><strong>Raison de l'échec :</strong></p>
                        <p class="text-danger">{{ $transaction->error_reason }}</p>
                    </div>
                </div>
                @endif

                @if($transaction->jeko_response)
                <div class="row mb-3">
                    <div class="col-md-12">
                        <p><strong>Réponse Jeko :</strong></p>
                        <pre class="bg-light p-3 rounded">{{ json_encode($transaction->jeko_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        @if(($transaction->type ?? null) === 'paiement_reservation' && $transaction->reservation)
        <div class="card shadow mb-4 border-warning">
            <div class="card-header py-3 bg-warning text-dark">
                <h6 class="m-0 font-weight-bold">Reversements (modèle 2)</h6>
            </div>
            <div class="card-body">
                @if($transaction->reservation->reversement_loueur_at)
                    {{-- <form action="{{ route('super-admin.recharges.reversementLoueur', $transaction) }}" method="POST" class="mb-2" onsubmit="return confirm('Créditer la balance paiement client du loueur ({{ number_format($montantLoueur ?? 0, 0, ',', ' ') }} FCFA) ?');">
                        @csrf
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-hand-holding-usd"></i> Faire le reversement au loueur
                        </button>
                    </form> --}}
                    @if(!$transaction->reservation->paye || $transaction->status !== 'completed')
                        <p class="small text-warning mb-2"><i class="fas fa-info-circle"></i> Le paiement doit être complété pour que le crédit soit possible. Sinon, utilisez « Vérifier le statut Jeko » en haut de page.</p>
                    @endif
                @else
                    <p class="text-success small mb-2"><i class="fas fa-check-circle"></i> Reversement loueur effectué</p>
                @endif
                @if($transaction->status === 'completed' && $transaction->reservation->paye)
                    @if($transaction->reservation->objet && ($transaction->reservation->objet->prix_caution ?? 0) > 0)
                        @if(!$transaction->reservation->caution_restituée_at)
                            @if($transaction->reservation->loueur_confirme_reception)
                            <form action="{{ route('super-admin.recharges.reversementCaution', $transaction) }}" method="POST" class="mb-2" onsubmit="return confirm('Marquer la caution comme restituée au client ? (Reversement effectif à faire côté Jeko si besoin)');">
                                @csrf
                                <button type="submit" class="btn btn-info btn-block">
                                    <i class="fas fa-undo"></i> Marquer reversement caution client
                                </button>
                            </form>
                            @else
                            <p class="small text-muted mb-2"><i class="fas fa-info-circle"></i> Reversement caution possible uniquement après confirmation de réception de l'objet par le loueur.</p>
                            @endif
                        @else
                        <p class="text-success small mb-2"><i class="fas fa-check-circle"></i> Caution marquée restituée</p>
                        @endif
                    @endif
                    @php
                        $ops = $transaction->reservation->reversementOperations ?? collect();
                        $hasLocationRecorded = $ops->where('type', 'location')->isNotEmpty();
                        $hasCautionRecorded = $ops->where('type', 'caution')->isNotEmpty();
                        $hasCautionToRefund = $transaction->reservation->objet && ($transaction->reservation->objet->prix_caution ?? 0) > 0;
                        $bothVirementsDone = $hasLocationRecorded && (!$hasCautionToRefund || $hasCautionRecorded);
                    @endphp
                    @if(!$bothVirementsDone)
                    <hr class="my-3">
                    <button type="button" class="btn btn-outline-primary btn-block" data-toggle="modal" data-target="#modalReversement">
                        <i class="fas fa-money-bill-wave"></i> Enregistrer un reversement (virement)
                    </button>
                    @endif
                @elseif(!$transaction->reservation->reversement_loueur_at)
                    {{-- Message déjà affiché sous le bouton --}}
                @else
                    <p class="small text-muted mb-0">Paiement non complété : reversements possibles après complétion.</p>
                @endif
            </div>
        </div>
        @endif
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Loueur</h6>
            </div>
            <div class="card-body">
                <p><strong>Structure :</strong> {{ $transaction->admin->nom_structure }}</p>
                <p><strong>Nom :</strong> {{ $transaction->admin->prenoms }} {{ $transaction->admin->nom }}</p>
                <p><strong>Email :</strong> {{ $transaction->admin->email }}</p>
                <p><strong>Téléphone :</strong> {{ $transaction->admin->mobile ?? 'N/A' }}</p>
                <p><strong>Balance actuelle :</strong> <strong class="text-success">{{ number_format($transaction->admin->balance, 0, ',', ' ') }} XOF</strong></p>
                @if(($transaction->type ?? null) === 'paiement_reservation')
                <p><strong>Balance paiement client :</strong> <strong class="text-success">{{ number_format($transaction->admin->balance_paiement_client ?? 0, 0, ',', ' ') }} XOF</strong></p>
                @endif
                <hr>
                <a href="{{ route('super-admin.loueurs.show', $transaction->admin) }}" class="btn btn-sm btn-primary btn-block">
                    <i class="fas fa-user-tie"></i> Voir le profil
                </a>
            </div>
        </div>
    </div>
</div>

@if(($transaction->type ?? null) === 'paiement_reservation' && $transaction->reservation && $transaction->status === 'completed')
<!-- Modal formulaire reversement (virement) -->
<div class="modal fade" id="modalReversement" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Enregistrer un reversement (virement Mobile Money)</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('super-admin.recharges.enregistrerReversement', $transaction) }}" method="POST" id="formReversement">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="reversement_type">Type de reversement</label>
                        <select name="type" id="reversement_type" class="form-control" required>
                            <option value="location">Location (reversement au loueur)</option>
                            <option value="caution" @if(!$transaction->reservation->loueur_confirme_reception || $transaction->reservation->caution_restituée_at) disabled @endif>Caution (reversement au client)</option>
                        </select>
                        @if(!$transaction->reservation->loueur_confirme_reception || $transaction->reservation->caution_restituée_at)
                            <small class="text-muted">Caution : possible uniquement après confirmation du loueur et si pas déjà restituée.</small>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="reversement_numero">Numéro du bénéficiaire</label>
                        <input type="text" name="numero" id="reversement_numero" class="form-control" placeholder="Ex. 07 01 02 03 04" maxlength="30" required>
                        <small class="text-muted">Numéro Mobile Money du loueur (location) ou du client (caution).</small>
                    </div>
                    <div class="form-group">
                        <label for="reversement_operateur">Opérateur Mobile Money</label>
                        <select name="operateur" id="reversement_operateur" class="form-control" required>
                            @foreach(\App\Models\ReversementOperation::operateurs() as $op)
                                <option value="{{ $op }}">{{ $op }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="reversement_montant">Montant (XOF)</label>
                        <input type="number" name="montant" id="reversement_montant" class="form-control" min="0" step="1" value="{{ (int) ($montantLoueur ?? 0) }}" required>
                        <small class="text-muted" id="reversement_montant_hint">Prérempli selon le type.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Enregistrer le reversement</button>
                </div>
            </form>
        </div>
    </div>
</div>
@php
    $montantLoueurJs = (int) ($montantLoueur ?? 0);
    $montantCautionJs = (int) ($montantCaution ?? 0);
@endphp
<script>
(function() {
    var modal = document.getElementById('modalReversement');
    if (!modal) return;
    var typeSelect = document.getElementById('reversement_type');
    var montantInput = document.getElementById('reversement_montant');
    var montantHint = document.getElementById('reversement_montant_hint');
    var montantLoueur = {{ $montantLoueurJs }};
    var montantCaution = {{ $montantCautionJs }};
    function updateMontant() {
        var type = typeSelect.value;
        if (type === 'location') {
            montantInput.value = montantLoueur;
            montantHint.textContent = 'Montant à reverser au loueur (location moins commission).';
        } else {
            montantInput.value = montantCaution;
            montantHint.textContent = 'Montant de la caution à restituer au client.';
        }
    }
    typeSelect.addEventListener('change', updateMontant);
    modal.addEventListener('show.bs.modal', function() { updateMontant(); });
})();
</script>
@endif

@include('super-admin.layouts.footer')
