<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Demandes d'inscription</title>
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

.box{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 0 10px rgba(0,0,0,0.08);
}

.success{
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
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

.btn-approve{
    background:#16a34a;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:8px;
    cursor:pointer;
}

.btn-reject{
    background:#dc2626;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:8px;
    cursor:pointer;
}

.actions{
    display:flex;
    justify-content:center;
    gap:8px;
}

@media(max-width:1000px){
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
            <h1>Demandes d'inscription</h1>
        </div>

        <div class="box">

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Validation</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pendingUsers as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name ?? (($user->nom ?? '') . ' ' . ($user->prenom ?? '')) }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role ?? 'employe' }}</td>
                            <td>
                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.users.approve', $user->id) }}">
                                        @csrf
                                        <button type="submit" class="btn-approve">Valider</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.users.reject', $user->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-reject" onclick="return confirm('Refuser et supprimer ce compte ?')">
                                            Refuser
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Aucune demande en attente</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>