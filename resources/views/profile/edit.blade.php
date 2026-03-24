<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon profil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{
            font-family:Arial, sans-serif;
            background:#f4f6f9;
            padding:30px;
        }
        .box{
            max-width:650px;
            margin:auto;
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
        }
        h1{
            text-align:center;
            margin-bottom:20px;
        }
        .top-links{
            display:flex;
            justify-content:center;
            gap:10px;
            margin-bottom:20px;
            flex-wrap:wrap;
        }
        .top-links a{
            text-decoration:none;
            background:#2563eb;
            color:white;
            padding:10px 14px;
            border-radius:8px;
        }
        .info{
            background:#f8fafc;
            border:1px solid #e5e7eb;
            border-radius:10px;
            padding:16px;
            margin-bottom:12px;
        }
        .label{
            font-weight:bold;
            color:#111827;
            margin-bottom:6px;
        }
        .value{
            color:#374151;
        }
        .btn{
            width:100%;
            margin-top:15px;
            padding:12px;
            border:none;
            border-radius:8px;
            color:white;
            font-size:16px;
            cursor:pointer;
            background:#111827;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Mon profil</h1>

        <div class="top-links">
            <a href="/pointage">Pointage</a>
            @if(auth()->check() && (auth()->user()->role ?? 'employe') === 'admin')
                <a href="/admin/dashboard">Admin</a>
            @endif
        </div>

        <div class="info">
            <div class="label">Nom</div>
            <div class="value">{{ $user->name ?? '-' }}</div>
        </div>

        <div class="info">
            <div class="label">Email</div>
            <div class="value">{{ $user->email ?? '-' }}</div>
        </div>

        <div class="info">
            <div class="label">Rôle</div>
            <div class="value">{{ $user->role ?? 'employe' }}</div>
        </div>

        <div class="info">
            <div class="label">Compte validé</div>
            <div class="value">{{ ($user->is_approved ?? false) ? 'Oui' : 'En attente' }}</div>
        </div>

        <div class="info">
            <div class="label">Date de création</div>
            <div class="value">{{ $user->created_at ?? '-' }}</div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn">Déconnexion</button>
        </form>
    </div>
</body>
</html>