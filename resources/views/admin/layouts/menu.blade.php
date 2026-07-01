<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #d71514 !important;">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}" style="padding: 1rem 0.5rem;">
        <div class="sidebar-brand-icon" style="display: flex; align-items: center; justify-content: center; width: 100%;">
            <img src="{{ asset('images/toutelocation.png') }}" alt="Toute Location" style="max-width: 100%; max-height: 60px; width: auto; height: auto; object-fit: contain;">
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Nav Item - Catégories -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.categories.index') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span>Catégories</span></a>
    </li>

    <!-- Nav Item - Objets -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.objets.index') }}">
            <i class="fas fa-fw fa-box"></i>
            <span>Catalogue d'objets</span></a>
    </li>

    <!-- Nav Item - Demandes de location -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.reservations.index') }}">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Demandes de location</span></a>
    </li>

    <!-- Nav Item - Litiges -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.litiges.index') }}">
            <i class="fas fa-fw fa-exclamation-triangle"></i>
            <span>Litiges</span></a>
    </li>

    <!-- Nav Item - Avis -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.avis.index') }}">
            <i class="fas fa-fw fa-star"></i>
            <span>Avis</span></a>
    </li>

    <!-- Nav Item - Factures -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.factures.index') }}">
            <i class="fas fa-fw fa-file-invoice"></i>
            <span>Factures</span></a>
    </li>

    <!-- Nav Item - Profil -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.profile.index') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>Mon profil</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.balance.recharge') }}">
            <i class="fas fa-fw fa-money-bill"></i>
            <span>Recharger la balance</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.balance.history') }}">
            <i class="fas fa-fw fa-history"></i>
            <span>Historique des paiements</span></a>
    </li>
    <li class="nav-item {{ request()->routeIs('admin.reversements.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.reversements.index') }}">
            <i class="fas fa-fw fa-exchange-alt"></i>
            <span>Reversements (virements)</span></a>
    </li>


</ul>
