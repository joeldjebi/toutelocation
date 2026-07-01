
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Tableau de bord - Toute Location</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/toutelocationicone.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/toutelocationicone.png') }}">

    <!-- Custom fonts for this template-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        /* Override bg-gradient-primary pour utiliser la couleur principale sans dégradé */
        .bg-gradient-primary {
            background-color: #d71514 !important;
            background-image: none !important;
        }
        span.relative.z-0.inline-flex.rtl\:flex-row-reverse.shadow-sm.rounded-md svg {
            width: 50px;
        }

        /* Styles pour rendre la balance plus visible */
        .balance-nav-link {
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .balance-nav-link:hover {
            background-color: #f8f9fc !important;
        }

        .balance-amount {
            display: inline-block;
            font-weight: 700 !important;
            font-size: 1rem !important;
            color: #1cc88a !important;
            background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-left: 0.5rem;
            padding: 0.25rem 0.75rem;
            background-color: rgba(28, 200, 138, 0.1);
            border-radius: 6px;
            border: 1px solid rgba(28, 200, 138, 0.2);
        }

        .balance-amount .balance-currency {
            font-size: 0.85rem;
            font-weight: 600;
            opacity: 0.8;
        }

        .balance-pending-badge {
            margin-left: 0.5rem;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        /* Responsive: ajuster la taille sur petits écrans */
        @media (max-width: 768px) {
            .balance-amount {
                font-size: 0.85rem !important;
                padding: 0.2rem 0.5rem;
            }

            .balance-amount .balance-currency {
                font-size: 0.75rem;
            }
        }
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        @include('admin.layouts.menu')
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <!-- Nav Item - Réservations en attente -->
                        @php
                            $adminId = Auth::guard('admin')->id();
                            $reservationsEnAttente = \App\Models\Reservation::whereHas('objet', function($q) use ($adminId) {
                                    $q->where('admin_id', $adminId);
                                })
                                ->where('statut', 'en_attente')
                                ->with(['objet', 'user'])
                                ->latest('created_at')
                                ->limit(5)
                                ->get();
                            $countReservations = \App\Models\Reservation::whereHas('objet', function($q) use ($adminId) {
                                    $q->where('admin_id', $adminId);
                                })
                                ->where('statut', 'en_attente')
                                ->count();
                        @endphp
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-calendar-check fa-fw"></i>
                                <!-- Counter - Réservations -->
                                @if($countReservations > 0)
                                    <span class="badge badge-danger badge-counter">{{ $countReservations > 9 ? '9+' : $countReservations }}</span>
                                @endif
                            </a>
                            <!-- Dropdown - Réservations -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    <i class="fas fa-clock"></i> Réservations en attente
                                </h6>
                                @if($reservationsEnAttente->count() > 0)
                                    @foreach($reservationsEnAttente as $reservation)
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.reservations.show', $reservation) }}">
                                            <div class="mr-3">
                                                <div class="icon-circle bg-warning">
                                                    <i class="fas fa-calendar text-white"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="small text-gray-500">{{ $reservation->created_at->format('d/m/Y à H:i') }}</div>
                                                <span class="font-weight-bold">
                                                    {{ $reservation->objet->nom }}
                                                </span>
                                                <div class="small text-gray-500">
                                                    @if($reservation->user)
                                                        {{ $reservation->user->nom }} {{ $reservation->user->prenoms }}
                                                    @else
                                                        {{ $reservation->nom }} {{ $reservation->prenoms }}
                                                    @endif
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="dropdown-item text-center text-gray-500">
                                        <i class="fas fa-check-circle"></i> Aucune réservation en attente
                                    </div>
                                @endif
                                <a class="dropdown-item text-center small text-gray-500" href="{{ route('admin.reservations.index', ['statut' => 'en_attente']) }}">
                                    Voir toutes les réservations
                                </a>
                            </div>
                        </li>

                        <!-- Nav Item - Litiges -->
                        @php
                            $litigesRecents = \App\Models\Litige::where('admin_id', $adminId)
                                ->whereIn('statut', ['ouvert', 'en_cours'])
                                ->with(['reservation.objet', 'user'])
                                ->latest('date_ouverture')
                                ->limit(5)
                                ->get();
                            $countLitiges = \App\Models\Litige::where('admin_id', $adminId)
                                ->whereIn('statut', ['ouvert', 'en_cours'])
                                ->count();
                            $countLitigesUrgents = \App\Models\Litige::where('admin_id', $adminId)
                                ->where('priorite', 'urgente')
                                ->whereIn('statut', ['ouvert', 'en_cours'])
                                ->count();
                        @endphp
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-exclamation-triangle fa-fw"></i>
                                <!-- Counter - Litiges -->
                                @if($countLitiges > 0)
                                    <span class="badge badge-danger badge-counter">{{ $countLitiges > 9 ? '9+' : $countLitiges }}</span>
                                @endif
                            </a>
                            <!-- Dropdown - Litiges -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    <i class="fas fa-exclamation-triangle"></i> Litiges actifs
                                    @if($countLitigesUrgents > 0)
                                        <span class="badge badge-danger ml-2">{{ $countLitigesUrgents }} urgent(s)</span>
                                    @endif
                                </h6>
                                @if($litigesRecents->count() > 0)
                                    @foreach($litigesRecents as $litige)
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.litiges.show', $litige) }}">
                                            <div class="dropdown-list-image mr-3">
                                                @if($litige->user)
                                                    <img class="rounded-circle"
                                                         src="https://ui-avatars.com/api/?name={{ urlencode($litige->user->nom . ' ' . $litige->user->prenoms) }}&background={{ $litige->priorite == 'urgente' ? 'e74a3b' : '4e73df' }}&color=fff&size=60"
                                                         alt="{{ $litige->user->nom }}">
                                                @else
                                                    <img class="rounded-circle"
                                                         src="https://ui-avatars.com/api/?name=Client&background=4e73df&color=fff&size=60"
                                                         alt="Client">
                                                @endif
                                                @if($litige->priorite == 'urgente')
                                                    <div class="status-indicator bg-danger"></div>
                                                @elseif($litige->statut == 'en_cours')
                                                    <div class="status-indicator bg-warning"></div>
                                                @else
                                                    <div class="status-indicator bg-success"></div>
                                                @endif
                                            </div>
                                            <div class="{{ $litige->priorite == 'urgente' ? 'font-weight-bold' : '' }}">
                                                <div class="text-truncate">
                                                    @if($litige->priorite == 'urgente')
                                                        <span class="badge badge-danger">URGENT</span>
                                                    @endif
                                                    {{ $litige->sujet }}
                                                </div>
                                                <div class="small text-gray-500">
                                                    @if($litige->user)
                                                        {{ $litige->user->nom }} {{ $litige->user->prenoms }}
                                                    @else
                                                        Client
                                                    @endif
                                                    · {{ $litige->date_ouverture->diffForHumans() }}
                                                </div>
                                                <div class="small text-gray-500">
                                                    {{ $litige->reservation->objet->nom }}
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="dropdown-item text-center text-gray-500">
                                        <i class="fas fa-check-circle"></i> Aucun litige actif
                                    </div>
                                @endif
                                <a class="dropdown-item text-center small text-gray-500" href="{{ route('admin.litiges.index') }}">
                                    Voir tous les litiges
                                </a>
                            </div>
                        </li>

                        <!-- Nav Item - Balance -->
                        @php
                            $adminUser = Auth::guard('admin')->user();
                            $adminId = $adminUser ? $adminUser->id : null;
                            $transactionsRecentes = $adminId ? \App\Models\Transaction::where('admin_id', $adminId)
                                ->orderBy('created_at', 'desc')
                                ->limit(5)
                                ->get() : collect();
                            $countTransactionsPending = $adminId ? \App\Models\Transaction::where('admin_id', $adminId)
                                ->where('status', 'pending')
                                ->count() : 0;
                            $modeleEco = $adminUser ? ($adminUser->modele_economique ?? 'commission_prepayee') : 'commission_prepayee';
                            $currentBalance = $adminUser ? $adminUser->balance : 0;
                            $balancePaiementClient = $adminUser ? ($adminUser->balance_paiement_client ?? 0) : 0;
                            $displayBalance = ($modeleEco === 'paiement_client') ? $balancePaiementClient : $currentBalance;
                        @endphp
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle balance-nav-link" href="#" id="balanceDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-wallet fa-fw"></i>
                                <!-- Balance -->
                                <span class="balance-amount">
                                    {{ number_format($displayBalance, 0, ',', ' ') }} <span class="balance-currency">FCFA</span>
                                </span>
                                @if($countTransactionsPending > 0)
                                    <span class="badge badge-warning badge-counter balance-pending-badge">{{ $countTransactionsPending }}</span>
                                @endif
                            </a>
                            <!-- Dropdown - Balance -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="balanceDropdown">
                                <h6 class="dropdown-header">
                                    <i class="fas fa-wallet"></i> {{ $modeleEco === 'paiement_client' ? 'Balance paiement client' : 'Ma Balance' }}
                                </h6>
                                <div class="dropdown-item d-flex align-items-center">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-coins text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold">
                                            {{ number_format($displayBalance, 0, ',', ' ') }} FCFA
                                        </div>
                                        <div class="small text-gray-500">
                                            {{ $modeleEco === 'paiement_client' ? 'Paiements clients (moins commission)' : 'Solde disponible (recharge)' }}
                                        </div>
                                    </div>
                                </div>
                                @if($modeleEco === 'paiement_client')
                                <div class="dropdown-item d-flex align-items-center">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-plus-circle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold">
                                            {{ number_format($currentBalance, 0, ',', ' ') }} FCFA
                                        </div>
                                        <div class="small text-gray-500">
                                            Balance recharge (prépayée)
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <div class="dropdown-divider"></div>
                                <h6 class="dropdown-header">
                                    <i class="fas fa-history"></i> Historique récent
                                </h6>
                                @if($transactionsRecentes->count() > 0)
                                    @foreach($transactionsRecentes as $transaction)
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.balance.history') }}">
                                            <div class="mr-3">
                                                @if($transaction->status === 'completed')
                                                    <div class="icon-circle bg-success">
                                                        <i class="fas fa-check text-white"></i>
                                                    </div>
                                                @elseif($transaction->status === 'pending')
                                                    <div class="icon-circle bg-warning">
                                                        <i class="fas fa-clock text-white"></i>
                                                    </div>
                                                @else
                                                    <div class="icon-circle bg-danger">
                                                        <i class="fas fa-times text-white"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="small text-gray-500">{{ $transaction->created_at->format('d/m/Y à H:i') }}</div>
                                                <span class="font-weight-bold">
                                                    {{ number_format($transaction->amount, 0, ',', ' ') }} FCFA
                                                </span>
                                                <div class="small text-gray-500">
                                                    @php
                                                        $methods = [
                                                            'wave' => 'Wave',
                                                            'orange' => 'Orange Money',
                                                            'mtn' => 'MTN',
                                                            'moov' => 'Moov',
                                                            'djamo' => 'DJAMO',
                                                        ];
                                                        $methodName = $methods[$transaction->payment_method] ?? $transaction->payment_method;
                                                    @endphp
                                                    {{ $methodName }}
                                                    @if($transaction->status === 'completed')
                                                        <span class="badge badge-success badge-sm">Réussi</span>
                                                    @elseif($transaction->status === 'pending')
                                                        <span class="badge badge-warning badge-sm">En attente</span>
                                                    @else
                                                        <span class="badge badge-danger badge-sm">Échoué</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="dropdown-item text-center text-gray-500">
                                        <i class="fas fa-inbox"></i> Aucune transaction
                                    </div>
                                @endif
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-center small text-gray-500" href="{{ route('admin.balance.recharge') }}">
                                    <i class="fas fa-plus-circle fa-sm fa-fw mr-1"></i>
                                    Recharger ma balance
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="{{ route('admin.balance.history') }}">
                                    <i class="fas fa-history fa-sm fa-fw mr-1"></i>
                                    Voir tout l'historique
                                </a>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        @if($adminUser)
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    {{ $adminUser->nom }} {{ $adminUser->prenoms }}
                                </span>
                                <img class="img-profile rounded-circle"
                                    src="https://ui-avatars.com/api/?name={{ urlencode($adminUser->nom . ' ' . $adminUser->prenoms) }}&background=4e73df&color=fff&size=128"
                                    alt="Profile">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-item-text">
                                    <div class="text-truncate">
                                        <strong>{{ $adminUser->nom }} {{ $adminUser->prenoms }}</strong>
                                    </div>
                                    <div class="text-truncate text-muted small">
                                        {{ $adminUser->email }}
                                    </div>
                                    <div class="text-truncate text-muted small">
                                        {{ $adminUser->nom_structure }}
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Tableau de bord
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.profile.index') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Mon profil
                                </a>
                                <a class="dropdown-item" href="{{ route('admin.profile.change-password') }}">
                                    <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Changer le mot de passe
                                </a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="border: none; background: none; width: 100%; text-align: left; cursor: pointer;">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </li>
                        @endif

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
