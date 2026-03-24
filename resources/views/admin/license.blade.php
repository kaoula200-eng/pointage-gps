<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de licence</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{
            font-family:Arial, sans-serif;
            background:#f4f6f9;
            margin:0;
            padding:0;
        }

        .container{
            max-width:600px;
            margin:60px auto;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
        }

        h1{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-top:15px;
            margin-bottom:5px;
        }

        input{
            width:100%;
            padding:10px;
            border-radius:8px;
            border:1px solid #ccc;
        }

        button{
            margin-top:20px;
            padding:12px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
        }

        .success{
            background:#d1fae5;
            padding:10px;
            margin-bottom:10px;
            border-radius:8px;
            color:#065f46;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Gestion de licence</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.license.update') }}">
        @csrf

        <label>Clé de licence</label>
        <input type="text" name="license_key" value="{{ $license_key ?? '' }}" required>

        <label>Code machine</label>
        <input type="text" name="machine_code" value="{{ $machine_code ?? '' }}" required>

        <button type="submit">Enregistrer</button>
    </form>
</div>

</body>

<div style="margin-bottom: 15px;">
    <button type="button" onclick="window.history.back()"
        style="display:inline-block; padding:10px 15px; border:none; border-radius:8px; background:#6c757d; color:#fff; cursor:pointer;">
        ⬅ Retour
    </button>
</div>


</html>