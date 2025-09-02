<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Requête invalide</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 50px; 
            background-color: #f8f9fa;
            text-align: center;
        }
        .error-container { 
            max-width: 500px; 
            margin: 0 auto; 
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .error-code { 
            font-size: 72px; 
            color: #fd7e14; 
            margin: 0; 
            font-weight: bold;
        }
        .error-message { 
            font-size: 24px; 
            color: #6c757d; 
            margin: 20px 0; 
        }
        .error-description { 
            color: #6c757d; 
            margin-bottom: 30px; 
        }
        .back-button { 
            background: #007bff; 
            color: white; 
            padding: 12px 24px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            text-decoration: none;
            display: inline-block;
        }
        .back-button:hover { 
            background: #0056b3; 
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1 class="error-code">400</h1>
        <h2 class="error-message">Requête invalide</h2>
        <p class="error-description">{{ $message ?? 'La requête que vous avez effectuée est invalide.' }}</p>
        <a href="javascript:history.back()" class="back-button">Retour</a>
    </div>
</body>
</html>
