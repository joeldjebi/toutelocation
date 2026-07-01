@include('admin.layouts.header')

<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-5">
        <div>
            <h1 class="h3 mb-2 text-gray-800" style="font-weight: 700;">
                <i class="fas fa-wallet fa-fw text-primary"></i> Recharger ma balance
            </h1>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">Rechargez votre compte en toute sécurité</p>
        </div>
        <div class="d-flex align-items-center mt-3 mt-sm-0">
            @php $adminUser = Auth::guard('admin')->user(); $modeleEco = $adminUser->modele_economique ?? 'commission_prepayee'; @endphp
            <div class="balance-card mr-3">
                <div class="balance-label">
                    @if($modeleEco === 'paiement_client')
                        Balance paiement client (principale)
                    @else
                        Balance actuelle
                    @endif
                </div>
                <div class="balance-amount">
                    @if($modeleEco === 'paiement_client')
                        {{ number_format($adminUser->balance_paiement_client ?? 0, 0, ',', ' ') }}
                    @else
                        {{ number_format($adminUser->balance ?? 0, 0, ',', ' ') }}
                    @endif
                    <span class="currency">FCFA</span>
                </div>
                @if($modeleEco === 'paiement_client')
                <div class="small opacity-75 mt-1">Balance recharge : {{ number_format($adminUser->balance ?? 0, 0, ',', ' ') }} FCFA</div>
                @endif
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">
                <i class="fas fa-arrow-left fa-sm"></i> Retour
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle"></i> {{ session('info') }}
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> Veuillez corriger les erreurs ci-dessous.
            <button type="button" class="close" data-dismiss="alert">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Recharge Form -->
    <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-9">
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-mobile-alt fa-fw"></i> Rechargement Mobile Money
                    </h6>
                </div>
                <div class="card-body">
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fas fa-info-circle" aria-hidden="true"></i>
                    <strong>Paiement sécurisé :</strong> Vous serez redirigé vers la plateforme de paiement Jeko Africa pour finaliser votre transaction de manière sécurisée.
                </div>

                <!-- Indicateur de validation en temps réel -->
                <div id="validation-summary" class="mb-3 d-none">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                        <strong>Validation requise :</strong>
                        <ul id="validation-list" class="mb-0 mt-2"></ul>
                    </div>
                </div>

                    <!-- Progress indicator -->
                    <div id="form-progress" class="mb-4 d-none">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                        </div>
                        <small class="text-muted mt-1">
                            <span id="progress-text">Complétez le formulaire</span>
                        </small>
                    </div>

                    <form method="POST" action="{{ route('admin.balance.recharge.process') }}" novalidate>
                        @csrf

                        <!-- Montant -->
                        <div class="form-group">
                            <label for="montant" class="form-label font-weight-bold">
                                <i class="fas fa-money-bill-wave" aria-hidden="true"></i> Montant à recharger *
                            </label>
                            <div class="input-group">
                                <input type="number"
                                       class="form-control @error('montant') is-invalid @enderror"
                                       id="montant"
                                       name="montant"
                                       value="{{ old('montant') }}"
                                       min="{{ $minAmount }}"
                                       max="{{ $maxAmount }}"
                                       step="1000"
                                       placeholder="Ex: 5000"
                                       aria-describedby="montant-help montant-error"
                                       required
                                       autocomplete="off">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="montant-currency">FCFA</span>
                                </div>
                            </div>
                            <small id="montant-help" class="form-text text-muted">
                                Minimum : {{ number_format($minAmount, 0, ',', ' ') }} FCFA - Maximum : {{ number_format($maxAmount, 0, ',', ' ') }} FCFA
                            </small>
                            @error('montant')
                                <div id="montant-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Opérateur Mobile Money -->
                        <div class="form-group">
                            <label for="operateur-group" class="form-label font-weight-bold">
                                <i class="fas fa-sim-card"></i> Opérateur Mobile Money *
                            </label>
                            <div class="row" role="radiogroup" aria-labelledby="operateur-group">
                                @php
                                    $operateurs = [
                                        'wave' => [
                                            'nom' => 'Wave',
                                            'image' => null, // Pas d'image disponible
                                            'couleur' => '#00d4aa'
                                        ],
                                        'orange' => [
                                            'nom' => 'Orange Money',
                                            'image' => asset('images/om.png'),
                                            'couleur' => '#ff7900'
                                        ],
                                        'mtn' => [
                                            'nom' => 'MTN Mobile Money',
                                            'image' => asset('images/MTN-CI.jpg'),
                                            'couleur' => '#ffc700'
                                        ],
                                        'moov' => [
                                            'nom' => 'Moov Money',
                                            'image' => asset('images/mm.webp'),
                                            'couleur' => '#0066cc'
                                        ],
                                        'djamo' => [
                                            'nom' => 'DJAMO',
                                            'image' => asset('images/djamo.jpg'),
                                            'couleur' => '#1a1a1a'
                                        ]
                                    ];
                                @endphp

                                @foreach($operateurs as $code => $operateur)
                                    <div class="col-6 col-md-4 col-lg-4 mb-3">
                                        <div class="operateur-card-wrapper">
                                            <div class="operateur-card {{ old('operateur') == $code ? 'selected' : '' }}"
                                                 onclick="selectOperateur('{{ $code }}')"
                                                 role="radio"
                                                 aria-checked="{{ old('operateur') == $code ? 'true' : 'false' }}"
                                                 tabindex="0"
                                                 onkeydown="handleKeyDown(event, '{{ $code }}')">
                                                <input type="radio"
                                                       name="operateur"
                                                       value="{{ $code }}"
                                                       id="{{ $code }}"
                                                       {{ old('operateur') == $code ? 'checked' : '' }}
                                                       class="d-none"
                                                       required>
                                                <div class="operateur-logo-container">
                                                    @if($operateur['image'])
                                                        <img src="{{ $operateur['image'] }}"
                                                             alt="{{ $operateur['nom'] }}"
                                                             class="operateur-logo-img">
                                                    @else
                                                        <div class="operateur-logo-placeholder" style="background: {{ $operateur['couleur'] }}">
                                                            {{ strtoupper(substr($code, 0, 4)) }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="operateur-name">{{ $operateur['nom'] }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('operateur')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Numéro de mobile -->
                        <div class="form-group">
                            <label for="numero_mobile" class="form-label font-weight-bold">
                                <i class="fas fa-phone" aria-hidden="true"></i> Numéro de mobile *
                            </label>
                            <input type="tel"
                                   class="form-control @error('numero_mobile') is-invalid @enderror"
                                   id="numero_mobile"
                                   name="numero_mobile"
                                   value="{{ old('numero_mobile') }}"
                                   placeholder="Ex: 01234567"
                                   maxlength="10"
                                   pattern="[0-9]{8,10}"
                                   aria-describedby="mobile-help mobile-error"
                                   autocomplete="tel"
                                   required>
                            <small id="mobile-help" class="form-text text-muted">
                                Numéro associé à votre compte mobile money (8 à 10 chiffres)
                            </small>
                            @error('numero_mobile')
                                <div id="mobile-error" class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group text-center">
                            <button type="submit"
                                    class="btn btn-success btn-lg px-5"
                                    id="submit-btn"
                                    disabled>
                                <span class="btn-text">
                                    <i class="fas fa-credit-card fa-fw" aria-hidden="true"></i>
                                    Confirmer le rechargement
                                </span>
                                <span class="btn-loading d-none">
                                    <i class="fas fa-spinner fa-spin" aria-hidden="true"></i>
                                    Traitement en cours...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Informations importantes -->
            <div class="card shadow mb-4 border-left-info">
                <div class="card-header py-3 d-flex align-items-center">
                    <i class="fas fa-info-circle text-info mr-2" aria-hidden="true"></i>
                    <h6 class="m-0 font-weight-bold text-info">Informations importantes</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-shield-alt text-success mr-3 mt-1" aria-hidden="true"></i>
                                <div>
                                    <h6 class="font-weight-bold text-success mb-2">Sécurité garantie</h6>
                                    <ul class="small text-muted pl-0 mb-0">
                                        <li>Données chiffrées et sécurisées</li>
                                        <li>Aucune donnée bancaire stockée</li>
                                        <li>Rechargement instantané validé</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-clock text-info mr-3 mt-1" aria-hidden="true"></i>
                                <div>
                                    <h6 class="font-weight-bold text-info mb-2">Service 24/7</h6>
                                    <ul class="small text-muted pl-0 mb-0">
                                        <li>Traitement instantané</li>
                                        <li>Disponible tous les jours</li>
                                        <li>Support technique réactif</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Conseils rapides -->
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="font-weight-bold text-dark mb-2">
                            <i class="fas fa-lightbulb text-warning" aria-hidden="true"></i> Conseils pour votre sécurité
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    • Vérifiez toujours le montant avant validation<br>
                                    • Assurez-vous que votre numéro mobile est correct<br>
                                    • Conservez votre reçu de transaction
                                </small>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">
                                    • Ne partagez jamais vos informations de paiement<br>
                                    • Contactez le support en cas de problème<br>
                                    • Vos fonds sont disponibles immédiatement
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Design moderne et léger pour les cartes d'opérateurs */
    .operateur-card-wrapper {
        position: relative;
    }

    .operateur-card {
        cursor: pointer;
        background: #ffffff;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-align: center;
        position: relative;
        overflow: hidden;
        will-change: transform, box-shadow, border-color;
    }

    .operateur-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        transform: scaleX(0);
        transition: transform 0.3s ease;
        transform-origin: left;
    }

    .operateur-card:hover {
        border-color: #667eea;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        transform: translateY(-4px);
    }

    .operateur-card:hover::before {
        transform: scaleX(1);
    }

    .operateur-card.selected {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }

    .operateur-card.selected::before {
        transform: scaleX(1);
    }

    .operateur-card:active {
        transform: translateY(-2px);
    }

    /* Gestion du focus pour l'accessibilité */
    .operateur-card:focus {
        outline: 2px solid #667eea;
        outline-offset: 2px;
    }

    /* Container du logo */
    .operateur-logo-container {
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
        border-radius: 8px;
        overflow: hidden;
        background: #f8f9fa;
    }

    /* Image du logo */
    .operateur-logo-img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        padding: 0.5rem;
    }

    /* Placeholder si pas d'image */
    .operateur-logo-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 14px;
        letter-spacing: 1px;
    }

    /* Nom de l'opérateur */
    .operateur-name {
        font-size: 0.875rem;
        font-weight: 600;
        color: #2d3748;
        margin-top: 0.5rem;
        transition: color 0.2s ease;
    }

    .operateur-card:hover .operateur-name,
    .operateur-card.selected .operateur-name {
        color: #667eea;
    }

    /* Formulaires modernes et légers */
    .form-group {
        margin-bottom: 1.75rem;
    }

    .form-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label i {
        color: #667eea;
        font-size: 1rem;
    }

    .form-control {
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #ffffff;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
        background: #ffffff;
    }

    .form-control::placeholder {
        color: #a0aec0;
        font-size: 0.9rem;
    }

    .input-group-text {
        background: #f7fafc;
        border: 1.5px solid #e2e8f0;
        border-left: none;
        color: #4a5568;
        font-weight: 500;
        border-radius: 0 10px 10px 0;
    }

    .input-group .form-control {
        border-right: none;
        border-radius: 10px 0 0 10px;
    }

    .input-group .form-control:focus + .input-group-append .input-group-text {
        border-color: #667eea;
    }

    /* Boutons modernes et légers */
    .btn-lg {
        padding: 0.875rem 2.5rem;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-success {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
    }

    .btn-success:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(72, 187, 120, 0.4);
        background: linear-gradient(135deg, #38a169 0%, #2f855a 100%);
    }

    .btn-success:active:not(:disabled) {
        transform: translateY(0);
    }

    .btn-secondary {
        background: #e2e8f0;
        color: #4a5568;
    }

    .btn-secondary:hover {
        background: #cbd5e0;
        transform: translateY(-1px);
    }

    .btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }

    /* Indicateur de chargement */
    .btn-loading {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert {
        animation: fadeInUp 0.3s ease-out;
    }

    .card {
        transition: box-shadow 0.2s ease;
    }

    .card:hover {
        box-shadow: 0 4px 20px rgba(0,0,0,0.15) !important;
    }


    /* Validation states */
    .form-control.is-valid {
        border-color: #28a745;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23dc3545' viewBox='0 0 12 12'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 4.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    /* Loading spinner */
    .fa-spin {
        animation: fa-spin 1s infinite linear;
    }

    @keyframes fa-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Progress indicator */
    .progress {
        background-color: #e9ecef;
        border-radius: 10px;
    }

    .progress-bar {
        transition: width 0.3s ease;
        border-radius: 10px;
    }

    /* Form validation enhancements */
    .form-control.is-valid:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    .form-control.is-invalid:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }

    /* Balance card moderne */
    .balance-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 1.25rem 1.75rem;
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        min-width: 180px;
    }

    .balance-label {
        font-size: 0.75rem;
        opacity: 0.9;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .balance-amount {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .balance-amount .currency {
        font-size: 0.9rem;
        font-weight: 500;
        opacity: 0.9;
    }

    /* Cards modernes et légères */
    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        transition: box-shadow 0.3s ease;
        background: #ffffff;
    }

    .card:hover {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 16px 16px 0 0 !important;
        border-bottom: none;
        padding: 1.25rem 1.5rem;
        font-weight: 600;
    }

    .card-body {
        padding: 2rem;
    }

    .border-left-info {
        border-left: 4px solid #667eea !important;
    }

    /* Alertes modernes */
    .alert {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.25rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .alert-info {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        color: #4a5568;
        border-left: 4px solid #667eea;
    }

    .alert-success {
        background: linear-gradient(135deg, rgba(72, 187, 120, 0.1) 0%, rgba(56, 161, 105, 0.1) 100%);
        color: #22543d;
        border-left: 4px solid #48bb78;
    }

    .alert-danger {
        background: linear-gradient(135deg, rgba(245, 101, 101, 0.1) 0%, rgba(229, 62, 62, 0.1) 100%);
        color: #742a2a;
        border-left: 4px solid #f56565;
    }

    .alert-warning {
        background: linear-gradient(135deg, rgba(237, 137, 54, 0.1) 0%, rgba(230, 126, 34, 0.1) 100%);
        color: #7c2d12;
        border-left: 4px solid #ed8936;
    }

    /* Progress bar moderne */
    .progress {
        background-color: #e2e8f0;
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
    }

    .progress-bar {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        transition: width 0.4s ease;
    }

    /* Input group moderne */
    .input-group {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border-radius: 10px;
        overflow: hidden;
    }

    /* Page heading moderne */
    .page-heading {
        margin-bottom: 2rem;
    }

    /* Espacement général amélioré */
    .container-fluid {
        padding: 2rem 1.5rem;
    }

    /* Responsive amélioré */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 1.5rem 1rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .operateur-card {
            padding: 0.75rem;
        }

        .operateur-logo-container {
            height: 50px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .balance-card {
            min-width: auto;
            width: 100%;
            margin-bottom: 1rem;
        }

        .balance-amount {
            font-size: 1.25rem;
        }
    }
</style>

<script>
    // Configuration depuis le serveur
    const MIN_MONTANT = {{ $minAmount }};
    const MAX_MONTANT = {{ $maxAmount }};

    // Gestion des opérateurs
    function selectOperateur(operateur) {
        // Reset all cards
        document.querySelectorAll('.operateur-card').forEach(card => {
            card.classList.remove('selected');
            card.setAttribute('aria-checked', 'false');
        });

        // Select the clicked card
        const selectedCard = document.querySelector(`[onclick="selectOperateur('${operateur}')"]`);
        if (selectedCard) {
            selectedCard.classList.add('selected');
            selectedCard.setAttribute('aria-checked', 'true');
        }

        // Check the radio button
        document.getElementById(operateur).checked = true;

        // Update form validation
        updateFormValidation();
    }

    // Gestion du clavier pour l'accessibilité
    function handleKeyDown(event, operateur) {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            selectOperateur(operateur);
        }
    }

    // Validation du montant
    function validateMontant() {
        const input = document.getElementById('montant');
        const value = parseInt(input.value) || 0;
        const isValid = value >= MIN_MONTANT && value <= MAX_MONTANT;

        input.classList.toggle('is-valid', isValid && input.value !== '');
        input.classList.toggle('is-invalid', !isValid && input.value !== '');

        return isValid;
    }

    // Validation du numéro mobile
    function validateMobile() {
        const input = document.getElementById('numero_mobile');
        const value = input.value.replace(/\D/g, '');
        const isValid = value.length >= 8 && value.length <= 10;

        input.classList.toggle('is-valid', isValid && input.value !== '');
        input.classList.toggle('is-invalid', !isValid && input.value !== '');

        return isValid;
    }

    // Validation de l'opérateur
    function validateOperateur() {
        return document.querySelector('input[name="operateur"]:checked') !== null;
    }

    // Mise à jour de la validation du formulaire
    function updateFormValidation() {
        const montantValid = validateMontant();
        const mobileValid = validateMobile();
        const operateurValid = validateOperateur();

        const submitBtn = document.getElementById('submit-btn');
        const validationSummary = document.getElementById('validation-summary');
        const validationList = document.getElementById('validation-list');
        const formProgress = document.getElementById('form-progress');
        const progressBar = formProgress.querySelector('.progress-bar');
        const progressText = document.getElementById('progress-text');

        const isFormValid = montantValid && mobileValid && operateurValid;

        // Calculate progress
        let completedFields = 0;
        let totalFields = 3;

        if (document.getElementById('montant').value !== '') completedFields++;
        if (document.getElementById('numero_mobile').value !== '') completedFields++;
        if (operateurValid) completedFields++;

        const progressPercent = (completedFields / totalFields) * 100;

        // Update progress indicator
        if (completedFields > 0) {
            formProgress.classList.remove('d-none');
            progressBar.style.width = `${progressPercent}%`;
            progressText.textContent = isFormValid ? 'Formulaire complet ✓' : `${completedFields}/${totalFields} champs remplis`;
        } else {
            formProgress.classList.add('d-none');
        }

        // Update submit button
        submitBtn.disabled = !isFormValid;
        submitBtn.classList.toggle('btn-success', isFormValid);
        submitBtn.classList.toggle('btn-secondary', !isFormValid);

        // Update validation summary
        if (!isFormValid && completedFields > 0) {
            const errors = [];
            if (!montantValid && document.getElementById('montant').value !== '') {
                errors.push('Montant invalide (1000 - 500000 FCFA)');
            }
            if (!mobileValid && document.getElementById('numero_mobile').value !== '') {
                errors.push('Numéro mobile invalide (8-10 chiffres)');
            }
            if (!operateurValid) {
                errors.push('Sélectionnez un opérateur');
            }

            if (errors.length > 0) {
                validationList.innerHTML = errors.map(error => `<li>${error}</li>`).join('');
                validationSummary.classList.remove('d-none');
            } else {
                validationSummary.classList.add('d-none');
            }
        } else {
            validationSummary.classList.add('d-none');
        }
    }

    // Gestion du chargement
    function setLoading(loading) {
        const submitBtn = document.getElementById('submit-btn');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');

        if (loading) {
            submitBtn.disabled = true;
            btnText.classList.add('d-none');
            btnLoading.classList.remove('d-none');
        } else {
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            updateFormValidation();
        }
    }

    // Formatage du numéro de mobile
    function formatMobileNumber(input) {
        // Remove any non-digit characters
        let value = input.value.replace(/\D/g, '');

        // Limit to 10 digits
        if (value.length > 10) {
            value = value.substring(0, 10);
        }

        input.value = value;
        validateMobile();
        updateFormValidation();
    }

    // Formatage du montant
    function formatMontant(input) {
        let value = input.value.replace(/\D/g, '');

        // Apply limits
        if (value) {
            const numValue = parseInt(value);
            if (numValue > MAX_MONTANT) {
                value = MAX_MONTANT.toString();
            } else if (numValue < MIN_MONTANT && value.length >= MIN_MONTANT.toString().length) {
                // Allow typing but don't enforce minimum until complete
            }
        }

        input.value = value;
        validateMontant();
        updateFormValidation();
    }

    // Initialisation
    document.addEventListener('DOMContentLoaded', function() {
        console.log('=== SCRIPT DE RECHARGEMENT BALANCE CHARGÉ ===');

        // Initialize selected operateur
        const checkedRadio = document.querySelector('input[name="operateur"]:checked');
        if (checkedRadio) {
            selectOperateur(checkedRadio.value);
        }

        // Set up event listeners
        document.getElementById('montant').addEventListener('input', function(e) {
            formatMontant(e.target);
        });

        document.getElementById('numero_mobile').addEventListener('input', function(e) {
            formatMobileNumber(e.target);
        });

        // Tooltips informatifs
        const tooltips = {
            montant: 'Entrez le montant à recharger entre 1000 et 500000 FCFA',
            numero_mobile: 'Votre numéro mobile associé au service mobile money',
            operateur: 'Sélectionnez votre opérateur mobile money préféré'
        };

        // Add tooltips to form fields
        Object.keys(tooltips).forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) {
                field.setAttribute('title', tooltips[fieldId]);
            }
        });

        // Form submission with AJAX and redirect to Jeko payment
        const form = document.querySelector('form');

        if (!form) {
            console.error('=== ERREUR: Formulaire non trouvé ! ===');
            return;
        }

        console.log('=== Formulaire trouvé, ajout de l\'event listener ===');
        console.log('Action du formulaire:', form.action);

        form.addEventListener('submit', function(e) {
            console.log('=== SOUMISSION DU FORMULAIRE INTERCEPTÉE ===');
            console.log('Type d\'événement:', e.type);
            console.log('Target:', e.target);

            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            console.log('preventDefault() appelé, soumission normale annulée');

            if (!validateMontant() || !validateMobile() || !validateOperateur()) {
                // Scroll to first error
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
                return false;
            }

            setLoading(true);

            // Get form data
            const formData = new FormData(this);
            const submitBtn = document.getElementById('submit-btn');

            // Créer un objet pour le log du payload
            const payload = {
                montant: formData.get('montant'),
                operateur: formData.get('operateur'),
                numero_mobile: formData.get('numero_mobile'),
                _token: formData.get('_token')
            };

            // Logger le payload côté client
            console.log('=== PAYLOAD ENVOYÉ ===');
            console.log('URL:', this.action);
            console.log('Méthode:', 'POST');
            console.log('Payload:', payload);
            console.log('Timestamp:', new Date().toISOString());
            console.log('========================');

            // Submit via AJAX
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            })
            .then(response => {
                // Logger la réponse HTTP
                console.log('=== RÉPONSE HTTP ===');
                console.log('Status:', response.status);
                console.log('Status Text:', response.statusText);
                console.log('Headers:', Object.fromEntries(response.headers.entries()));
                console.log('===================');

                // Vérifier si la réponse est bien du JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    console.error('La réponse n\'est pas du JSON ! Content-Type:', contentType);
                    throw new Error('La réponse du serveur n\'est pas au format JSON');
                }

                return response.json();
            })
            .then(data => {
                // Logger la réponse JSON
                console.log('=== RÉPONSE JSON ===');
                console.log('Data:', data);
                console.log('Timestamp:', new Date().toISOString());
                console.log('===================');

                if (data.success && data.redirect_url) {
                    console.log('=== OUVERTURE DANS UN NOUVEL ONGLET ===');
                    console.log('URL:', data.redirect_url);

                    setLoading(false);

                    // Méthode 1: Créer un lien invisible et le cliquer (plus fiable)
                    const link = document.createElement('a');
                    link.href = data.redirect_url;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    link.style.display = 'none';
                    link.id = 'jeko-payment-link';
                    document.body.appendChild(link);

                    console.log('Lien créé, tentative de clic...');

                    // Cliquer sur le lien pour ouvrir dans un nouvel onglet
                    try {
                        link.click();
                        console.log('Lien cliqué avec succès');

                        // Retirer le lien après un court délai
                        setTimeout(() => {
                            if (link.parentNode) {
                                link.parentNode.removeChild(link);
                            }
                        }, 100);
                    } catch (e) {
                        console.error('Erreur lors du clic sur le lien:', e);
                    }

                    // Méthode 2: Essayer aussi avec window.open en parallèle
                    let paymentWindow = null;
                    try {
                        paymentWindow = window.open(data.redirect_url, '_blank', 'noopener,noreferrer');
                        console.log('window.open appelé, résultat:', paymentWindow);
                    } catch (e) {
                        console.error('Erreur avec window.open:', e);
                    }

                    // Toujours afficher un message avec un bouton de secours
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-info alert-dismissible fade show mt-3';
                    alertDiv.id = 'payment-redirect-alert';
                    alertDiv.innerHTML = `
                        <i class="fas fa-external-link-alt"></i>
                        <strong>Page de paiement</strong>
                        <br><br>
                        <p>La page de paiement devrait s'ouvrir dans un nouvel onglet. Si ce n'est pas le cas, cliquez sur le bouton ci-dessous :</p>
                        <a href="${data.redirect_url}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-lg" id="payment-redirect-btn" onclick="console.log('Bouton cliqué manuellement')">
                            <i class="fas fa-credit-card"></i> Ouvrir la page de paiement Jeko
                        </a>
                        <button type="button" class="close" data-dismiss="alert">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    `;
                    document.querySelector('.card-body').insertBefore(alertDiv, document.querySelector('.card-body').firstChild);
                    alertDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });

                    // Si la fenêtre a été ouverte avec window.open, surveiller sa fermeture
                    if (paymentWindow && !paymentWindow.closed) {
                        const checkClosed = setInterval(() => {
                            try {
                                if (paymentWindow.closed) {
                                    clearInterval(checkClosed);
                                    console.log('Fenêtre de paiement fermée');
                                    // Recharger la page pour mettre à jour la balance
                                    setTimeout(() => {
                                        window.location.reload();
                                    }, 1000);
                                }
                            } catch (e) {
                                // La fenêtre peut être dans un autre domaine, on ne peut pas vérifier
                                clearInterval(checkClosed);
                            }
                        }, 1000);
                    }
                } else {
                    throw new Error(data.message || 'Erreur lors de la création de la demande de paiement');
                }
            })
            .catch(error => {
                // Logger l'erreur côté client
                console.error('=== ERREUR LORS DE LA SOUMISSION ===');
                console.error('Error:', error);
                console.error('Error Message:', error.message);
                console.error('Error Stack:', error.stack);
                console.error('Timestamp:', new Date().toISOString());
                console.error('=====================================');

                setLoading(false);

                // Si c'est une erreur de parsing JSON, c'est que la page s'est rechargée
                if (error.message && error.message.includes('JSON')) {
                    console.error('Erreur de parsing JSON - la page a peut-être été rechargée');
                }

                // Afficher l'erreur
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show mt-3';
                alertDiv.innerHTML = `
                    <i class="fas fa-exclamation-circle"></i>
                    <strong>Erreur :</strong> ${error.message || 'Une erreur est survenue. Veuillez réessayer.'}
                    <button type="button" class="close" data-dismiss="alert">
                        <span aria-hidden="true">&times;</span>
                    </button>
                `;
                document.querySelector('.card-body').insertBefore(alertDiv, document.querySelector('.card-body').firstChild);

                // Scroll to error
                alertDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        // Initial validation
        updateFormValidation();
    });
</script>

@include('admin.layouts.footer')
