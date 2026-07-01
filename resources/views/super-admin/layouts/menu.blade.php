<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #2c3e50 !important;">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('super-admin.dashboard') }}" style="padding: 1rem 0.5rem;">
        <div class="sidebar-brand-icon" style="display: flex; align-items: center; justify-content: center; width: 100%;">
            <img src="{{ asset('images/toutelocation.png') }}" alt="Toute Location" style="max-width: 100%; max-height: 60px; width: auto; height: auto; object-fit: contain;">
        </div>
        <div class="sidebar-brand-text mx-3" style="color: #fff; font-size: 0.85rem; margin-top: 0.5rem;">
            <span class="badge badge-warning">SUPER ADMIN</span>
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Gestion Globale
    </div>

    <!-- Nav Item - Utilisateurs -->
    <li class="nav-item {{ request()->routeIs('super-admin.users.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.users.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Utilisateurs</span></a>
    </li>

    <!-- Nav Item - Loueurs -->
    <li class="nav-item {{ request()->routeIs('super-admin.loueurs.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.loueurs.index') }}">
            <i class="fas fa-fw fa-user-tie"></i>
            <span>Loueurs</span></a>
    </li>

    <!-- Nav Item - Objets -->
    <li class="nav-item {{ request()->routeIs('super-admin.objets.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.objets.index') }}">
            <i class="fas fa-fw fa-box"></i>
            <span>Objets</span></a>
    </li>

    <!-- Nav Item - Brouillons -->
    <li class="nav-item {{ request()->routeIs('super-admin.objet-brouillons.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.objet-brouillons.index') }}">
            <i class="fas fa-fw fa-file-alt"></i>
            <span>Brouillons d'objets ou services</span></a>
    </li>

    <!-- Nav Item - Réservations -->
    <li class="nav-item {{ request()->routeIs('super-admin.reservations.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.reservations.index') }}">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Réservations</span></a>
    </li>

    <!-- Nav Item - Rechargements de balance (modèle 1) -->
    <li class="nav-item {{ request()->routeIs('super-admin.recharges.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.recharges.index') }}">
            <i class="fas fa-fw fa-wallet"></i>
            <span>Rechargements balance</span></a>
    </li>

    <!-- Nav Item - Paiements clients (modèle 2) -->
    <li class="nav-item {{ request()->routeIs('super-admin.paiements-clients.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.paiements-clients.index') }}">
            <i class="fas fa-fw fa-credit-card"></i>
            <span>Paiements clients</span></a>
    </li>

    <!-- Nav Item - Reversements (virements) -->
    <li class="nav-item {{ request()->routeIs('super-admin.reversements.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.reversements.index') }}">
            <i class="fas fa-fw fa-exchange-alt"></i>
            <span>Reversements (virements)</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Modération
    </div>

    <!-- Nav Item - Litiges -->
    <li class="nav-item {{ request()->routeIs('super-admin.litiges.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.litiges.index') }}">
            <i class="fas fa-fw fa-exclamation-triangle"></i>
            <span>Litiges</span></a>
    </li>

    <!-- Nav Item - Avis -->
    <li class="nav-item {{ request()->routeIs('super-admin.avis.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.avis.index') }}">
            <i class="fas fa-fw fa-star"></i>
            <span>Avis</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Configuration
    </div>

    <!-- Nav Item - Catégories -->
    <li class="nav-item {{ request()->routeIs('super-admin.categories.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.categories.index') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span>Catégories</span></a>
    </li>

    <!-- Nav Item - Sous-catégories -->
    <li class="nav-item {{ request()->routeIs('super-admin.sous-categories.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.sous-categories.index') }}">
            <i class="fas fa-fw fa-tag"></i>
            <span>Sous-catégories</span></a>
    </li>

    <!-- Nav Item - Pays -->
    <li class="nav-item {{ request()->routeIs('super-admin.pays.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.pays.index') }}">
            <i class="fas fa-fw fa-globe"></i>
            <span>Pays</span></a>
    </li>

    <!-- Nav Item - Villes -->
    <li class="nav-item {{ request()->routeIs('super-admin.villes.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.villes.index') }}">
            <i class="fas fa-fw fa-city"></i>
            <span>Villes</span></a>
    </li>

    <!-- Nav Item - Communes -->
    <li class="nav-item {{ request()->routeIs('super-admin.communes.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.communes.index') }}">
            <i class="fas fa-fw fa-map-marker-alt"></i>
            <span>Communes</span></a>
    </li>

    <!-- Nav Item - Types de location -->
    <li class="nav-item {{ request()->routeIs('super-admin.types-location.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.types-location.index') }}">
            <i class="fas fa-fw fa-list"></i>
            <span>Types de location</span></a>
    </li>

    <!-- Nav Item - Super Admins -->
    <li class="nav-item {{ request()->routeIs('super-admin.super-admins.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.super-admins.index') }}">
            <i class="fas fa-fw fa-user-shield"></i>
            <span>Super Admins</span></a>
    </li>

    <!-- Nav Item - Paramètres -->
    <li class="nav-item {{ request()->routeIs('super-admin.parametres.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.parametres.index') }}">
            <i class="fas fa-fw fa-cog"></i>
            <span>Paramètres</span></a>
    </li>

    <!-- Nav Item - Moyens de paiement -->
    <li class="nav-item {{ request()->routeIs('super-admin.payment-operateurs.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('super-admin.payment-operateurs.index') }}">
            <i class="fas fa-fw fa-money-bill-wave"></i>
            <span>Moyens de paiement</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
