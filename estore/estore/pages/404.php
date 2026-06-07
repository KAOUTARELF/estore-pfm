<?php
// pages/404.php — Page non trouvée
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page non trouvée - E-STORE</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .error-404 {
            text-align: center;
            padding: 4rem 1rem;
        }
        .error-404 h1 {
            font-size: 6rem;
            color: #e94560;
            margin-bottom: 1rem;
        }
        .error-404 p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="error-404">
        <h1>404</h1>
        <p>La page que vous cherchez n'existe pas.</p>
        <a href="index.php?page=home" class="btn btn-primary">Retour à l'accueil</a>
    </div>
</body>
</html>