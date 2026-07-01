<aside class="proprio-sidebar">
    <nav class="proprio-sidebar-nav">
        <a class="proprio-sidebar-link {{ request()->routeIs('public.user.proprietaire.dashboard') ? 'active' : '' }}" href="{{ route('public.user.proprietaire.dashboard') }}">
            <i class="fas fa-th-large"></i>
            <span>Tableau de bord</span>
        </a>
        <a class="proprio-sidebar-link {{ request()->routeIs('public.user.proprietaire.objets.*') ? 'active' : '' }}" href="{{ route('public.user.proprietaire.objets.index') }}">
            <i class="fas fa-box-open"></i>
            <span>Mes objets et services</span>
        </a>
        <a class="proprio-sidebar-link {{ request()->routeIs('public.user.proprietaire.reservations.*') ? 'active' : '' }}" href="{{ route('public.user.proprietaire.reservations.index') }}">
            <i class="fas fa-calendar-check"></i>
            <span>Demandes</span>
        </a>
        <a class="proprio-sidebar-link {{ request()->routeIs('public.user.proprietaire.factures.*') ? 'active' : '' }}" href="{{ route('public.user.proprietaire.factures.index') }}">
            <i class="fas fa-file-invoice"></i>
            <span>Factures</span>
        </a>
        <a class="proprio-sidebar-link {{ request()->routeIs('public.user.proprietaire.litiges.*') ? 'active' : '' }}" href="{{ route('public.user.proprietaire.litiges.index') }}">
            <i class="fas fa-exclamation-triangle"></i>
            <span>Litiges</span>
        </a>
        <a class="proprio-sidebar-link {{ request()->routeIs('public.user.proprietaire.avis.*') ? 'active' : '' }}" href="{{ route('public.user.proprietaire.avis.index') }}">
            <i class="fas fa-star"></i>
            <span>Avis</span>
        </a>
        <hr class="proprio-sidebar-hr">
        <a class="proprio-sidebar-link {{ request()->routeIs('public.user.proprietaire.balance.recharge') ? 'active' : '' }}" href="{{ route('public.user.proprietaire.balance.recharge') }}">
            <i class="fas fa-wallet"></i>
            <span>Recharger la balance</span>
        </a>
        <a class="proprio-sidebar-link {{ request()->routeIs('public.user.proprietaire.balance.history') ? 'active' : '' }}" href="{{ route('public.user.proprietaire.balance.history') }}">
            <i class="fas fa-history"></i>
            <span>Historique des paiements</span>
        </a>
        <hr class="proprio-sidebar-hr">
        <a class="proprio-sidebar-link proprio-sidebar-back" href="{{ route('public.user.dashboard') }}">
            <i class="fas fa-arrow-left"></i>
            <span>Retour à mon espace client</span>
        </a>
    </nav>
</aside>
