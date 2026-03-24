<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>À propos - GeoTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{
            font-family:Arial, sans-serif;
            background:#f4f6f9;
            margin:0;
            padding:20px;
            color:#111827;
        }

        .container{
            max-width:900px;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:16px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
            text-align:center;
        }

        .logo{
            width:180px;
            max-width:100%;
            margin-bottom:20px;
        }

        h1{
            margin-bottom:15px;
        }

        p{
            color:#4b5563;
            line-height:1.7;
            font-size:16px;
            margin-bottom:12px;
        }

        .info{
            background:#f3f4f6;
            padding:15px;
            border-radius:10px;
            margin-top:15px;
        }

        .btn{
            display:inline-block;
            margin-top:25px;
            text-decoration:none;
            background:#2563eb;
            color:white;
            padding:12px 18px;
            border-radius:10px;
            font-weight:bold;
        }

        .footer{
            margin-top:25px;
            font-size:14px;
            color:#6b7280;
        }
    </style>
</head>
<body>

<div class="container">

    <img src="{{ asset('images/geotrack.png') }}" alt="GeoTrack Logo" class="logo">

    <h1>À propos de GeoTrack</h1>

    <div class="info">
        <p><strong>Application :</strong> Système de suivi de pointage GPS</p>
        <p><strong>Version :</strong> 1.0.0</p>
        <p><strong>Entreprise :</strong> GeoTrack</p>
        <p>
            GeoTrack est une application permettant de suivre les présences
            des employés grâce à la géolocalisation GPS.
            Elle facilite la gestion des horaires, du pointage
            et de l'historique des présences.
        </p>
    </div>

    <a href="/" class="btn">Retour à l'accueil</a>

    <div class="footer">
        © {{ date('Y') }} GeoTrack
    </div>

</div>

</body>
</html>