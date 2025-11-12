<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre nouveau mot de passe</title>
    <style>
        body {
            background: #f6f6f6;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .mail-container {
            max-width: 480px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            padding: 32px 24px 24px 24px;
        }
        .logo {
            display: block;
            margin: 0 auto 24px auto;
            max-width: 180px;
        }
        h1 {
            color: #e09c1b;
            font-size: 1.5rem;
            margin-bottom: 18px;
            text-align: center;
        }
        .password-box {
            background: #f8f9fa;
            border: 1px solid #e09c1b;
            color: #222;
            font-size: 1.2rem;
            padding: 12px 18px;
            border-radius: 6px;
            margin: 18px 0 24px 0;
            text-align: center;
            letter-spacing: 2px;
            font-weight: bold;
        }
        .footer {
            color: #888;
            font-size: 0.95rem;
            text-align: center;
            margin-top: 32px;
        }
    </style>
</head>
<body>
    <div class="mail-container">
        <img src="{{ url('logo.png') }}" alt="Attijari Bank" class="logo">
        <h1>Bonjour {{ $name }},</h1>
        <p>Votre nouveau mot de passe est :</p>
        <div class="password-box">{{ $password }}</div>
        <p>Veuillez vous connecter et changer votre mot de passe dès que possible.</p>
        <div class="footer">
            &copy; {{ date('Y') }} Attijari Bank. Tous droits réservés.
        </div>
    </div>
</body>
</html>
