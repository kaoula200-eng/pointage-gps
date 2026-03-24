<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>GeoTrack - Pointage GPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{
            box-sizing:border-box;
            margin:0;
            padding:0;
        }

        body{
            font-family:Arial, sans-serif;
            background:#f3f4f6;
            color:#111827;
            min-height:100vh;
            padding:20px;
        }

        .wrapper{
            max-width:900px;
            margin:0 auto;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .container{
            width:100%;
            background:#ffffff;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
            padding:40px 30px;
            text-align:center;
        }

        .logo{
            width:220px;
            max-width:100%;
            height:auto;
            display:block;
            margin:0 auto 20px;
        }

        h1{
            font-size:40px;
            margin-bottom:15px;
            color:#0f172a;
        }

        p{
            font-size:18px;
            line-height:1.6;
            color:#4b5563;
            max-width:700px;
            margin:0 auto 30px;
        }

        .buttons{
            display:flex;
            justify-content:center;
            gap:15px;
            flex-wrap:wrap;
        }

        .btn{
            text-decoration:none;
            padding:14px 24px;
            border-radius:12px;
            color:white;
            font-weight:bold;
            font-size:16px;
            min-width:160px;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            transition:0.2s ease;
        }

        .btn:hover{
            transform:translateY(-2px);
            opacity:0.95;
        }

        .btn-login{ background:#2563eb; }
        .btn-register{ background:#16a34a; }
        .btn-pointage{ background:#111827; }
        .btn-admin{ background:#7c3aed; }
        .btn-profile{ background:#f59e0b; }

        .footer{
            margin-top:30px;
            text-align:center;
            font-size:14px;
            color:#6b7280;
            line-height:1.8;
        }

        .footer a{
            color:#2563eb;
            text-decoration:none;
            margin:0 4px;
        }

        .footer a:hover{
            text-decoration:underline;
        }

        @media (max-width: 768px){
            body{
                padding:14px;
            }

            .container{
                padding:30px 20px;
                border-radius:16px;
            }

            .logo{
                width:170px;
                margin-bottom:16px;
            }

            h1{
                font-size:30px;
                line-height:1.2;
            }

            p{
                font-size:16px;
                margin-bottom:24px;
            }

            .buttons{
                flex-direction:column;
                gap:12px;
            }

            .btn{
                width:100%;
                min-width:unset;
                padding:15px 18px;
                font-size:16px;
            }
        }

        @media (max-width: 480px){
            .container{
                padding:24px 16px;
            }

            .logo{
                width:145px;
            }

            h1{
                font-size:26px;
            }

            p{
                font-size:15px;
            }

            .btn{
                font-size:15px;
                padding:14px 16px;
                border-radius:10px;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="container">
        <img src="{{ asset('images/geotrack.png') }}" alt="GeoTrack Logo" class="logo">

        <h1>Système de pointage GPS</h1>
        <p>
            Bienvenue sur GeoTrack, votre solution de pointage basée sur la géolocalisation.
            Connectez-vous pour enregistrer vos présences rapidement depuis votre téléphone.
        </p>

        <div class="buttons">
            @guest
                <a href="{{ route('login') }}" class="btn btn-login">Connexion</a>
                <a href="{{ route('register') }}" class="btn btn-register">Inscription</a>
            @endguest

            @auth
                <a href="/pointage" class="btn btn-pointage">Pointage</a>
                <a href="/profile" class="btn btn-profile">Profil</a>

                @if((auth()->user()->role ?? 'employe') === 'admin')
                    <a href="/admin/dashboard" class="btn btn-admin">Dashboard Admin</a>
                @endif
            @endauth
        </div>

        <div class="footer">
            © {{ date('Y') }} GeoTrack -
            <a href="/about">À propos</a> |
            <a href="/license">Licence</a> |
            <a href="/open-source-licenses">Licences Open Source</a>
        </div>
    </div>
</div>

</body>
</html>