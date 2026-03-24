<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des pointages</title>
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

        .box{
            background:white;
            padding:20px;
            border-radius:12px;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
        }

        .topbar{
            background:white;
            padding:15px 20px;
            border-radius:12px;
            margin-bottom:20px;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
        }

        h1{
            margin:0;
        }

        .success{
            background:#dcfce7;
            color:#166534;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px;
        }

        .top-actions{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            flex-wrap:wrap;
            margin-bottom:20px;
        }

        .sort-links a{
            text-decoration:none;
            margin-right:10px;
            color:#2563eb;
            font-weight:bold;
        }

        .btn-danger{
            background:#dc2626;
            color:white;
            border:none;
            padding:10px 14px;
            border-radius:8px;
            cursor:pointer;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        th{
            background:#16a34a;
            color:white;
        }

        tr:nth-child(even){
            background:#f9fafb;
        }

        @media(max-width: 1000px){
            .wrapper{
                flex-direction:column;
            }

            .sidebar{
                width:auto;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">

    @include('admin.partials.sidebar')

    <div class="content">

        <div class="topbar">
            <h1>Historique des pointages</h1>
        </div>

        <div class="box">

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.pointages.deleteSelected') }}">
                @csrf
                @method('DELETE')

                <div class="top-actions">
                    <div class="sort-links">
                        <a href="{{ route('admin.historique', ['sort' => 'nom']) }}">Trier par Nom</a>
                        <a href="{{ route('admin.historique', ['sort' => 'email']) }}">Trier par Email</a>
                        <a href="{{ route('admin.historique', ['sort' => 'date']) }}">Trier par Date</a>
                    </div>

                    <button type="submit" class="btn-danger" onclick="return confirm('Supprimer les pointages sélectionnés ?')">
                        Supprimer la sélection
                    </button>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAll"></th>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Date / Heure</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td>
                                    <input type="checkbox" name="ids[]" value="{{ $attendance->id }}" class="row-checkbox">
                                </td>
                                <td>{{ $attendance->id }}</td>
                                <td>
                                    {{ $attendance->employee->user->nom ?? $attendance->employee->user->name ?? '' }}
                                    {{ $attendance->employee->user->prenom ?? '' }}
                                </td>
                                <td>{{ $attendance->employee->user->email ?? 'N/A' }}</td>
                                <td>{{ $attendance->type_pointage }}</td>
                                <td>{{ $attendance->date_heure }}</td>
                                <td>{{ $attendance->latitude }}</td>
                                <td>{{ $attendance->longitude }}</td>
                                <td>{{ $attendance->statut }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">Aucun pointage trouvé</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </form>

        </div>
    </div>
</div>

<script>
    document.getElementById('checkAll').addEventListener('click', function () {
        let checkboxes = document.querySelectorAll('.row-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
</script>

</body>
</html>