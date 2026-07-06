<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déconnexion - Agenda Étudiant</title>
    <link rel="stylesheet" href="/Application/Public/css/general.css">
</head>
<body>
    <div class="logout-page">
        <div class="logout-card">
            <h1>Vous avez été déconnecté</h1>
            <p>Merci d'avoir utilisé Agenda Étudiant.</p>
            <div class="profile-actions">
                <a href="connexion.php" class="btn-primary">Se reconnecter</a>
                <a href="accueil.php" class="btn-secondary">Retour à l'accueil</a>
            </div>
        </div>
    </div>
</body>
</html>