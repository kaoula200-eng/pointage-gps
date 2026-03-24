<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Licence invalide</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body{
            font-family:Arial, sans-serif;
            background:#f3f4f6;
            display:flex;
            align-items:center;
            justify-content:center;
            min-height:100vh;
            margin:0;
            padding:20px;
        }

        .box{
            background:white;
            padding:30px;
            border-radius:16px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
            max-width:500px;
            width:100%;
            text-align:center;
        }

        h1{
            color:#b91c1c;
            margin-bottom:15px;
        }

        p{
            color:#374151;
            font-size:16px;
            line-height:1.6;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Accès refusé</h1>
        <p>{{ $message }}</p>
    </div>
</body>
</html>
