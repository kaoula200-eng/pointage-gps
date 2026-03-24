<div class="sidebar">
    <h2>Admin</h2>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.historique') }}">Historique</a>
    <a href="{{ route('admin.schedule-groups') }}">Groupes d'horaires</a>
    <a href="{{ route('admin.users') }}">Gestion des comptes</a>
    <a href="{{ route('admin.pending-users') }}">Demandes d'inscription</a>
    <a href="{{ route('admin.license.index') }}">Licence</a>
    <a href="{{ route('pointage') }}">Page Employé</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">Déconnexion</button>
    </form>
</div>