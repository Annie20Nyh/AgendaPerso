<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Config/Database.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: /Application/index.php?page=formulaire_connexion&a=index");
    exit();
}

$id = $_SESSION['user_id'];

// Récupérer les informations de l'utilisateur depuis la table ETUDIANT
try {
    $bdd = Database::getConnexion();
    $stmt = $bdd->prepare("SELECT * FROM ETUDIANT WHERE idEtudiant = :id LIMIT 1");
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $user = false;
}

// Si utilisateur introuvable
if (!$user) {
    session_destroy();
    header("Location: /Application/index.php?page=formulaire_connexion&a=index");
    exit();
}

$succes = isset($_SESSION['succes']) ? $_SESSION['succes'] : null;
unset($_SESSION['succes'], $_SESSION['erreur']);

// Photo par défaut si vide
$photo = !empty($user['photo']) ? $user['photo'] : 'default.png';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Agenda Étudiant</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
    <link rel="stylesheet" href="/Application/Public/css/profil.css">
</head>

<body>

<div class="app">

    <!-- SIDEBAR CENTRALISÉE -->
    <aside class="sidebar">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <h1 class="page-title">Mon profil</h1>

        <?php if (!empty($succes)): ?>
            <div class="message-alert succes"><?= htmlspecialchars($succes) ?></div>
        <?php endif; ?>

        <div class="profile-container">

            <!-- PHOTO ET ACTIONS -->
            <div class="profile-sidebar">
                <div class="profile-picture-container">
                    <?php if (!empty($user['photo']) && file_exists(__DIR__ . '/../uploads/' . $user['photo'])): ?>
                        <img 
                            src="uploads/<?= htmlspecialchars($user['photo']) ?>" 
                            alt="Photo de profil"
                            class="profile-picture">
                    <?php else: ?>
                        <div class="profile-picture default-avatar">
                            <?= strtoupper(substr(htmlspecialchars($user['nomEtudiant']), 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- INFOS -->
            <div class="profile-content">
                <div class="info-grid">
                    <div class="info-item">
                        <label>Nom complet</label>
                        <span><?= htmlspecialchars($user['nomEtudiant']) ?></span>
                    </div>

                    <div class="info-item">
                        <label>Email</label>
                        <span><?= htmlspecialchars($user['emailEtudiant']) ?></span>
                    </div>

                    <div class="info-item">
                        <label>Téléphone</label>
                        <span><?= !empty($user['telephone']) ? htmlspecialchars($user['telephone']) : 'Non renseigné' ?></span>
                    </div>

                    <div class="info-item">
                        <label>Université</label>
                        <span><?= !empty($user['universite']) ? htmlspecialchars($user['universite']) : 'Non renseignée' ?></span>
                    </div>

                    <div class="info-item">
                        <label>Filière</label>
                        <span><?= !empty($user['filiere']) ? htmlspecialchars($user['filiere']) : 'Non renseignée' ?></span>
                    </div>

                    <div class="info-item">
                        <label>Niveau</label>
                        <span><?= !empty($user['niveau']) ? htmlspecialchars($user['niveau']) : 'Non renseigné' ?></span>
                    </div>
                </div>

                <div class="profile-actions">
                    <a href="/Application/index.php?page=formulaire_modification_profil&a=index" class="btn-primary">
                        Modifier le profil
                    </a>
                    <!-- <a href="parametre.php" class="btn-secondary">
                        Paramètres
                    </a>
                    <a href="deconnexion.php" class="btn-danger">
                        Déconnexion
                    </a> -->
                </div>
            </div>

        </div>

    </main>

</div>

</body>
</html>
