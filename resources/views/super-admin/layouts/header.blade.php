<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Super Admin - Toute Location</title>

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
        /* Override bg-gradient-primary pour super admin */
        .bg-gradient-primary {
            background-color: #2c3e50 !important;
            background-image: none !important;
        }

        /* Sidebar super admin */
        .sidebar {
            background-color: #2c3e50 !important;
        }

        .sidebar .nav-item .nav-link {
            color: rgba(255, 255, 255, 0.8);
        }

        .sidebar .nav-item .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav-item.active .nav-link {
            color: #fff !important;
            background-color: rgba(255, 255, 255, 0.25) !important;
            font-weight: 600;
            border-left: 3px solid #f39c12;
        }
        
        .sidebar .nav-item.active .nav-link i {
            color: #f39c12;
        }

        /* Badge super admin */
        .badge-super-admin {
            background-color: #f39c12;
            color: #fff;
            padding: 0.25rem 0.5rem;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* Sidebar fixe */
        #accordionSidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            height: 100vh !important;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            width: 224px;
        }

        /* Ajuster le contenu principal pour compenser la sidebar fixe */
        #content-wrapper {
            margin-left: 224px;
            width: calc(100% - 224px);
        }

        /* S'assurer que le wrapper prend toute la hauteur */
        #wrapper {
            overflow-x: hidden;
        }

        /* Sur mobile, sidebar normale */
        @media (max-width: 768px) {
            #accordionSidebar {
                position: relative !important;
                height: auto !important;
                width: 100%;
            }
            
            #content-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        @include('super-admin.layouts.menu')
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

                        <!-- Nav Item - User Information -->
                        @php
                            $superAdminUser = Auth::guard('super_admin')->user();
                        @endphp
                        @if($superAdminUser)
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <span class="badge badge-super-admin mr-2">SUPER ADMIN</span>
                                    {{ $superAdminUser->nom }} {{ $superAdminUser->prenoms }}
                                </span>
                                <img class="img-profile rounded-circle"
                                    src="https://ui-avatars.com/api/?name={{ urlencode($superAdminUser->nom . ' ' . $superAdminUser->prenoms) }}&background=2c3e50&color=fff&size=128"
                                    alt="Profile">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-item-text">
                                    <div class="text-truncate">
                                        <strong>{{ $superAdminUser->nom }} {{ $superAdminUser->prenoms }}</strong>
                                        <span class="badge badge-super-admin ml-2">SUPER ADMIN</span>
                                    </div>
                                    <div class="text-truncate text-muted small">
                                        {{ $superAdminUser->email }}
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('super-admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Tableau de bord
                                </a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('super-admin.logout') }}" method="POST" style="display: inline;">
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
