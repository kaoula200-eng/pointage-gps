<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Groupes d'horaires</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        *{ box-sizing:border-box; }

        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:#f3f4f6;
            color:#111827;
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
            padding:18px 22px;
            border-radius:14px;
            margin-bottom:20px;
            box-shadow:0 8px 24px rgba(0,0,0,0.06);
        }

        .topbar h1{
            margin:0;
            font-size:32px;
        }

        .card{
            background:white;
            border-radius:16px;
            box-shadow:0 8px 24px rgba(0,0,0,0.06);
            padding:24px;
            margin-bottom:20px;
        }

        .card h2{
            margin-top:0;
            margin-bottom:20px;
        }

        .success{
            background:#dcfce7;
            color:#166534;
            padding:12px 14px;
            border-radius:10px;
            margin-bottom:15px;
        }

        .error{
            background:#fee2e2;
            color:#991b1b;
            padding:12px 14px;
            border-radius:10px;
            margin-bottom:15px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
        }

        input[type="text"],
        input[type="number"],
        input[type="time"]{
            width:100%;
            padding:12px 14px;
            border:1px solid #d1d5db;
            border-radius:10px;
            font-size:15px;
            background:white;
        }

        .btn{
            border:none;
            padding:12px 18px;
            border-radius:10px;
            cursor:pointer;
            font-weight:bold;
            font-size:15px;
        }

        .btn-primary{
            background:#2563eb;
            color:white;
        }

        .btn-danger{
            background:#dc2626;
            color:white;
        }

        .day-card{
            border:1px solid #e5e7eb;
            border-radius:14px;
            padding:16px;
            margin-bottom:16px;
            background:#f9fafb;
        }

        .day-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:14px;
            flex-wrap:wrap;
            gap:10px;
        }

        .day-title{
            font-size:18px;
            font-weight:bold;
        }

        .day-grid{
            display:grid;
            grid-template-columns:repeat(2, 1fr);
            gap:14px;
        }

        .pause-box{
            margin-top:14px;
            padding:14px;
            background:white;
            border:1px dashed #cbd5e1;
            border-radius:12px;
        }

        .pause-grid{
            display:grid;
            grid-template-columns:repeat(2, 1fr);
            gap:14px;
            margin-top:12px;
        }

        .inline-check{
            display:flex;
            align-items:center;
            gap:8px;
            font-weight:bold;
        }

        .table-wrap{
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:900px;
        }

        th, td{
            border-bottom:1px solid #e5e7eb;
            padding:14px 12px;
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

        .mini{
            font-size:13px;
            color:#374151;
            line-height:1.6;
        }

        .badge{
            display:inline-block;
            padding:6px 10px;
            border-radius:999px;
            background:#eff6ff;
            color:#1d4ed8;
            font-size:12px;
            font-weight:bold;
            margin:2px;
        }

        @media(max-width: 900px){
            .wrapper{
                flex-direction:column;
            }

            .sidebar{
                width:auto;
            }

            .content{
                padding:18px;
            }

            .day-grid,
            .pause-grid{
                grid-template-columns:1fr;
            }

            .topbar h1{
                font-size:26px;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">

    @include('admin.partials.sidebar')

    <div class="content">

        <div class="topbar">
            <h1>Groupes d'horaires</h1>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <h2>Créer un groupe avec planning par jour</h2>

            <form method="POST" action="{{ route('admin.schedule-groups.store') }}">
                @csrf

                <div style="margin-bottom:18px;">
                    <label for="nom">Nom du groupe</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom') }}" placeholder="Ex : Équipe matin" required>
                </div>

                <div style="margin-bottom:22px;">
                    <label for="marge_retard">Marge retard (minutes)</label>
                    <input type="number" id="marge_retard" name="marge_retard" value="{{ old('marge_retard', 0) }}" min="0">
                </div>

                @foreach($jours as $key => $label)
                    <div class="day-card">
                        <div class="day-header">
                            <div class="day-title">{{ $label }}</div>

                            <label class="inline-check">
                                <input type="checkbox" name="planning[{{ $key }}][actif]" value="1"
                                    {{ old("planning.$key.actif") ? 'checked' : '' }}>
                                Jour actif
                            </label>
                        </div>

                        <div class="day-grid">
                            <div>
                                <label>Heure d'entrée</label>
                                <input type="time" name="planning[{{ $key }}][heure_entree]"
                                    value="{{ old("planning.$key.heure_entree") }}">
                            </div>

                            <div>
                                <label>Heure de sortie</label>
                                <input type="time" name="planning[{{ $key }}][heure_sortie]"
                                    value="{{ old("planning.$key.heure_sortie") }}">
                            </div>
                        </div>

                        <div class="pause-box">
                            <label class="inline-check">
                                <input type="checkbox" name="planning[{{ $key }}][pause_active]" value="1"
                                    {{ old("planning.$key.pause_active") ? 'checked' : '' }}>
                                Pause activée
                            </label>

                            <div class="pause-grid">
                                <div>
                                    <label>Début de pause</label>
                                    <input type="time" name="planning[{{ $key }}][pause_debut]"
                                        value="{{ old("planning.$key.pause_debut") }}">
                                </div>

                                <div>
                                    <label>Fin de pause</label>
                                    <input type="time" name="planning[{{ $key }}][pause_fin]"
                                        value="{{ old("planning.$key.pause_fin") }}">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <button type="submit" class="btn btn-primary">Créer le groupe</button>
            </form>
        </div>

        <div class="card">
            <h2>Liste des groupes</h2>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Marge retard</th>
                            <th>Planning hebdomadaire</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($groups as $group)
                            <tr>
                                <td>{{ $group->nom }}</td>
                                <td>{{ $group->marge_retard }} min</td>
                                <td class="mini" style="text-align:left;">
                                    @php
                                        $planning = $group->planning_semaine ?? [];
                                    @endphp

                                    @foreach($jours as $key => $label)
                                        @php
                                            $day = $planning[$key] ?? null;
                                        @endphp

                                        @if($day && !empty($day['actif']))
                                            <div style="margin-bottom:8px;">
                                                <span class="badge">{{ $label }}</span>
                                                Entrée : {{ $day['heure_entree'] ?? '--:--' }}
                                                | Sortie : {{ $day['heure_sortie'] ?? '--:--' }}

                                                @if(!empty($day['pause_active']))
                                                    | Pause : {{ $day['pause_debut'] ?? '--:--' }} - {{ $day['pause_fin'] ?? '--:--' }}
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.schedule-groups.delete', $group->id) }}" onsubmit="return confirm('Supprimer ce groupe ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Aucun groupe d’horaires créé</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

</body>
</html>