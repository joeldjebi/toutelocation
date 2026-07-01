<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identifiants Super Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
        }
        .credentials {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #2c3e50;
        }
        .credential-item {
            margin: 15px 0;
        }
        .credential-label {
            font-weight: bold;
            color: #2c3e50;
            display: block;
            margin-bottom: 5px;
        }
        .credential-value {
            background-color: #f4f4f4;
            padding: 10px;
            border-radius: 3px;
            font-family: monospace;
            font-size: 14px;
            word-break: break-all;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #2c3e50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Bienvenue sur Toute Location</h1>
        <p>Vos identifiants Super Admin</p>
    </div>
    
    <div class="content">
        <p>Bonjour <strong>{{ $prenoms }} {{ $nom }}</strong>,</p>
        
        <p>Votre compte Super Admin a été créé avec succès. Voici vos identifiants de connexion :</p>
        
        <div class="credentials">
            <div class="credential-item">
                <span class="credential-label">Rôle :</span>
                <span class="credential-value">{{ ucfirst($role) }}</span>
            </div>
            <div class="credential-item">
                <span class="credential-label">URL de connexion :</span>
                <span class="credential-value">{{ $loginUrl }}</span>
            </div>
            <div class="credential-item">
                <span class="credential-label">Email :</span>
                <span class="credential-value">{{ $email }}</span>
            </div>
            <div class="credential-item">
                <span class="credential-label">Mot de passe :</span>
                <span class="credential-value">{{ $password }}</span>
            </div>
        </div>
        
        <div class="warning">
            <strong>⚠️ Important :</strong> Pour des raisons de sécurité, veuillez changer ce mot de passe après votre première connexion.
        </div>
        
        <p>
            <a href="{{ $loginUrl }}" class="button">Se connecter maintenant</a>
        </p>
        
        <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>
        
        <p>Cordialement,<br>
        <strong>L'équipe Toute Location</strong></p>
    </div>
    
    <div class="footer">
        <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
        <p>&copy; {{ date('Y') }} Toute Location. Tous droits réservés.</p>
    </div>
</body>
</html>
