<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des comptes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{
            font-family:Arial,sans-serif;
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

        .content{
            flex:1;
            padding:30px;
        }

        .box{
            background:white;
            padding:20px;
            border-radius:12px;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
            margin-bottom:20px;
        }

        input, select{
            width:100%;
            padding:10px;
            margin-top:8px;
            margin-bottom:12px;
            border:1px solid #ddd;
            border-radius:8px;
            box-sizing:border-box;
        }

        .btn{
            background:#16a34a;
            color:white;
            border:none;
            padding:10px 14px;
            border-radius:8px;
            cursor:pointer;
        }

        .btn-danger{
            background:#dc2626;
            color:white;
            border:none;
            padding:8px 12px;
            border-radius:8px;
            cursor:pointer;
        }

        .schedule-form{
            margin:0;
        }

        .schedule-select{
            min-width:180px;
            margin:0;
            padding:8px;
            border:1px solid #ddd;
            border-radius:8px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
            vertical-align:middle;
        }

        th{
            background:#16a34a;
            color:white;
        }

        .success{
            background:#dcfce7;
            color:#166534;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px;
        }

        .error{
            background:#fee2e2;
            color:#991b1b;
            padding:12px;
            border-radius:8px;
            margin-bottom:15px;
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
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="box">
            <h2>Ajouter un compte</h2>

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <label>Nom</label>
                <input type="text" name="name" required>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>Mot de passe</label>
                <input type="password" name="password" required>

                <label>Rôle</label>
                <select name="role" id="roleSelect" required>
                    <option value="employe">Employé</option>
                    <option value="admin">Admin</option>
                </select>

                <div id="scheduleGroupBlock">
                    <label>Groupe horaire (pour employé)</label>
                    <select name="schedule_group_id">
                        <option value="">Aucun</option>
                        @foreach($scheduleGroups as $group)
                            <option value="{{ $group->id }}">
                                {{ $group->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn">Créer le compte</button>
            </form>
        </div>

        <div class="box">
            <h2>Liste des comptes</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Validation</th>
                        <th>Groupe horaire</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>{{ $user->is_approved ? 'Oui' : 'Non' }}</td>

                            <td>
                                @if(($user->role ?? 'employe') === 'employe')
                                    <form method="POST" action="{{ route('admin.users.schedule-group', $user->id) }}" class="schedule-form">
                                        @csrf
                                        @method('PATCH')

                                        <select name="schedule_group_id" class="schedule-select" onchange="this.form.submit()">
                                            <option value="">Aucun</option>

                                            @foreach($scheduleGroups as $group)
                                                <option value="{{ $group->id }}"
                                                    {{ (($user->employee?->schedule_group_id ?? null) == $group->id) ? 'selected' : '' }}>
                                                    {{ $group->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" onsubmit="return confirm('Supprimer ce compte ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Aucun compte trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('roleSelect');
    const scheduleGroupBlock = document.getElementById('scheduleGroupBlock');

    function toggleScheduleGroup() {
        if (roleSelect.value === 'admin') {
            scheduleGroupBlock.style.display = 'none';
        } else {
            scheduleGroupBlock.style.display = 'block';
        }
    }

    roleSelect.addEventListener('change', toggleScheduleGroup);
    toggleScheduleGroup();
</script>
</body>
</html>