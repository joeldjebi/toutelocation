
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

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    {{ Auth::guard('admin')->user()->nom }} {{ Auth::guard('admin')->user()->prenoms }}
                                </span>
                                <img class="img-profile rounded-circle"
                                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('admin')->user()->nom . ' ' . Auth::guard('admin')->user()->prenoms) }}&background=4e73df&color=fff&size=128"
                                    alt="Profile">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-item-text">
                                    <div class="text-truncate">
                                        <strong>{{ Auth::guard('admin')->user()->nom }} {{ Auth::guard('admin')->user()->prenoms }}</strong>
                                    </div>
                                    <div class="text-truncate text-muted small">
                                        {{ Auth::guard('admin')->user()->email }}
                                    </div>
                                    <div class="text-truncate text-muted small">
                                        {{ Auth::guard('admin')->user()->nom_structure }}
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

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
