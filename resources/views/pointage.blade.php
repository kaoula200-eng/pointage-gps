<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Pointage GPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body{
            font-family:Arial, sans-serif;
            background:#f4f6f9;
            padding:30px;
        }

        .box{
            max-width:600px;
            margin:auto;
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 0 10px rgba(0,0,0,0.08);
        }

        h1{
            text-align:center;
            margin-bottom:25px;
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

        button{
            width:100%;
            padding:15px;
            margin-top:10px;
            border:none;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
        }

        .entree{
            background:#16a34a;
            color:white;
        }

        .sortie{
            background:#dc2626;
            color:white;
        }

        .info{
            margin-top:20px;
            background:#f1f5f9;
            padding:15px;
            border-radius:8px;
            font-size:14px;
        }

        .message{
            margin-top:15px;
            font-weight:bold;
            text-align:center;
        }

        .logout-form{
            margin-top:20px;
        }

        .logout-btn{
            background:#111827;
            color:white;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Pointage GPS</h1>

        <div class="top-links">
            <a href="/pointage">Pointage</a>

            @if(auth()->check() && (auth()->user()->role ?? 'employe') === 'admin')
                <a href="/admin/pending-users">Admin</a>
            @endif

            <a href="/profile">Profil</a>
        </div>

        <button class="entree" onclick="envoyerPointage('entree')">Pointer Entrée</button>
        <button class="sortie" onclick="envoyerPointage('sortie')">Pointer Sortie</button>

        <div class="info">
            <p><strong>Latitude :</strong> <span id="lat">En attente...</span></p>
            <p><strong>Longitude :</strong> <span id="lng">En attente...</span></p>
            <p><strong>Statut :</strong> <span id="status">Prêt</span></p>
        </div>

        <div class="message" id="message"></div>

        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Déconnexion</button>
        </form>
    </div>

    <script>
        let latitude = null;
        let longitude = null;

        function recupererPosition() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    latitude = position.coords.latitude;
                    longitude = position.coords.longitude;

                    document.getElementById('lat').innerText = latitude;
                    document.getElementById('lng').innerText = longitude;
                    document.getElementById('status').innerText = "Position détectée";
                }, function() {
                    document.getElementById('status').innerText = "GPS refusé ou indisponible";
                });
            } else {
                document.getElementById('status').innerText = "Géolocalisation non supportée";
            }
        }

        function envoyerPointage(type) {
            if (!latitude || !longitude) {
                document.getElementById('message').innerText = "Position GPS non disponible.";
                return;
            }

            fetch('/pointer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    type: type,
                    latitude: latitude,
                    longitude: longitude
                })
            })
            .then(async response => {
                let data = await response.json();
                document.getElementById('message').innerText = data.message ?? 'Réponse reçue';
            })
            .catch(error => {
                document.getElementById('message').innerText = "Erreur lors du pointage";
            });
        }

        recupererPosition();
    </script>
</body>
</html>