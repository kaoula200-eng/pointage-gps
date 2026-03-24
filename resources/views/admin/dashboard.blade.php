<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{
            font-family:Arial, sans-serif;
            background:#f4f6f9;
            margin:0;
            padding:0;
        }

        .wrapper{
            display:flex;
            min-height:100vh;
        }

        .sidebar{
            width:250px;
            background:#111827;
            color:white;
            padding:20px;
        }

        .sidebar h2{
            text-align:center;
            margin-bottom:25px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            background:#1f2937;
            padding:12px;
            margin-bottom:10px;
            border-radius:8px;
        }

        .sidebar a:hover{
            background:#2563eb;
        }

        .logout-btn{
            width:100%;
            margin-top:20px;
            background:#dc2626;
            color:white;
            border:none;
            padding:12px;
            border-radius:8px;
            cursor:pointer;
        }

        .content{
            flex:1;
            padding:30px;
        }

        .topbar{
            background:white;
            padding:15px 20px;
            border-radius:12px;
            margin-bottom:20px;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
        }

        h1,h2{
            margin-top:0;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:20px;
            margin-bottom:25px;
        }

        .card{
            background:white;
            padding:20px;
            border-radius:12px;
            text-align:center;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
        }

        .card h2{
            margin:0;
            font-size:32px;
            color:#16a34a;
        }

        .card p{
            margin-top:10px;
            color:#555;
        }

        .box{
            background:white;
            padding:20px;
            border-radius:12px;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
            margin-bottom:20px;
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
            min-width:700px;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
            vertical-align:top;
        }

        th{
            background:#16a34a;
            color:white;
        }

        tr:nth-child(even){
            background:#f9fafb;
        }

        .badge{
            display:inline-block;
            padding:6px 10px;
            border-radius:999px;
            font-size:12px;
            font-weight:bold;
        }

        .badge-entree{
            background:#dcfce7;
            color:#166534;
        }

        .badge-sortie{
            background:#dbeafe;
            color:#1d4ed8;
        }

        .badge-attente{
            background:#fef3c7;
            color:#92400e;
        }

        .group-users{
            text-align:left;
            line-height:1.8;
        }

        .group-users div{
            padding:4px 0;
            border-bottom:1px dashed #e5e7eb;
        }

        .group-users div:last-child{
            border-bottom:none;
        }

        @media(max-width: 1000px){
            .cards{
                grid-template-columns:repeat(2,1fr);
            }

            .wrapper{
                flex-direction:column;
            }

            .sidebar{
                width:auto;
            }
        }

        @media(max-width: 600px){
            .cards{
                grid-template-columns:1fr;
            }

            .content{
                padding:15px;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <div class="sidebar">
        <h2>Admin</h2>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.historique') }}">Historique</a>
        <a href="{{ route('admin.schedule-groups') }}">Groupes d'horaires</a>
        <a href="{{ route('admin.users') }}">Gestion des comptes</a>
        <a href="{{ route('admin.pending-users') }}">Demandes d'inscription</a>
        <a href="{{ route('admin.pointages.export') }}">Export Excel</a>
        <a href="{{ route('pointage') }}">Page Employé</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Déconnexion</button>
        </form>
    </div>

    <div class="content">

        <div class="topbar">
            <h1>Dashboard Administrateur</h1>
        </div>

        <div class="cards">
            <div class="card">
                <h2>{{ $totalEmployees ?? 0 }}</h2>
                <p>Total employés</p>
            </div>

            <div class="card">
                <h2>{{ $totalAttendances ?? 0 }}</h2>
                <p>Total pointages</p>
            </div>

            <div class="card">
                <h2>{{ $todayEntrees ?? 0 }}</h2>
                <p>Entrées aujourd’hui</p>
            </div>

            <div class="card">
                <h2>{{ $todaySorties ?? 0 }}</h2>
                <p>Sorties aujourd’hui</p>
            </div>
        </div>

        <div class="box">
            <h2>Derniers pointages</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Date / Heure</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($recentAttendances ?? collect()) as $attendance)
                        <tr>
                            <td>{{ $attendance->id }}</td>
                            <td>{{ $attendance->employee->user->name ?? (($attendance->employee->user->nom ?? '') . ' ' . ($attendance->employee->user->prenom ?? '')) }}</td>
                            <td>{{ $attendance->employee->user->email ?? 'N/A' }}</td>
                            <td>{{ $attendance->type_pointage }}</td>
                            <td>{{ $attendance->date_heure }}</td>
                            <td>{{ $attendance->statut }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Aucun pointage trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="box">
            <h2>Utilisateurs par groupe horaire</h2>

            <table>
                <thead>
                    <tr>
                        <th>Groupe</th>
                        <th>Utilisateurs</th>
                        <th>Nombre</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($scheduleGroups ?? collect()) as $group)
                        <tr>
                            <td>{{ $group->nom }}</td>
                            <td class="group-users">
                                @forelse(($group->employees ?? collect()) as $employee)
                                    <div>
                                        {{ $employee->user->name ?? (($employee->user->nom ?? '') . ' ' . ($employee->user->prenom ?? '')) }}
                                        <br>
                                        <small>{{ $employee->user->email ?? '' }}</small>
                                    </div>
                                @empty
                                    Aucun utilisateur
                                @endforelse
                            </td>
                            <td>{{ ($group->employees ?? collect())->count() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Aucun groupe trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="box">
            <h2>Récapitulatif du jour</h2>

            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Groupe</th>
                        <th>Statut pointage</th>
                        <th>Dernier pointage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($usersRecap ?? collect()) as $user)
                        <tr>
                            <td>{{ $user->nom }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->groupe }}</td>
                            <td>
                                @if($user->statut_pointage === 'Entrée')
                                    <span class="badge badge-entree">Entrée</span>
                                @elseif($user->statut_pointage === 'Sortie')
                                    <span class="badge badge-sortie">Sortie</span>
                                @else
                                    <span class="badge badge-attente">En attente</span>
                                @endif
                            </td>
                            <td>{{ $user->dernier_pointage ?? 'Aucun' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Aucun utilisateur trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>