<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Événements - Agenda Étudiant</title>
    <link rel="stylesheet" href="/Application/Public/css/formulaire_modification_profil.css">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
</head>
<body>
    <div class="app">
        <!-- SIDEBAR CENTRALISÉE -->
        <aside class="sidebar">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>
        <main class="main">

        <h1 class="page-title">Modifier mon profil</h1>

        <?php if (!empty($erreur)): ?>
            <div class="message-alert erreur"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form action="/Application/index.php?page=formulaire_modification_profil&a=submit" method="POST" enctype="multipart/form-data">
        <div class="profile-container">
            
            <!-- PHOTO -->
            <div class="profile-sidebar">
                <div class="profile-picture-container">
                    <?php if (!empty($user['photo']) && file_exists(__DIR__ . '/../uploads/' . $user['photo'])): ?>
                        <img
                            src="uploads/<?= htmlspecialchars($user['photo']) ?>"
                            alt="Photo de profil"
                            class="profile-picture"
                        >
                    <?php else: ?>
                        <div class="profile-picture default-avatar">
                            <?= strtoupper(substr(htmlspecialchars($user['nomEtudiant']), 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <label class="change-photo-btn">
                        Changer la photo
                        <input type="file" name="photo" accept="image/*">
                    </label>
                </div>
            </div>

            <!-- FORMULAIRE -->
            <div class="profile-content">
                <div class="form-grid">

                    <div class="champ">
                        <label for="nom">Nom complet</label>
                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            value="<?= htmlspecialchars(isset($user['nomEtudiant']) ? $user['nomEtudiant'] : '') ?>"
                        >
                    </div>

                    <div class="champ">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= htmlspecialchars(isset($user['emailEtudiant']) ? $user['emailEtudiant'] : '') ?>"
                        >
                    </div>

                    <div class="champ">
                        <label for="telephone">Téléphone</label>
                        <input
                            type="tel"
                            id="telephone"
                            name="telephone"
                            value="<?= htmlspecialchars(isset($user['telephone']) ? $user['telephone'] : '') ?>"
                        >
                    </div>

                    <div class="champ">
                        <label for="universite">Université</label>
                        <input
                            type="text"
                            id="universite"
                            name="universite"
                            value="<?= htmlspecialchars(isset($user['universite']) ? $user['universite'] : '') ?>"
                        >
                    </div>

                    <div class="champ">
                        <label for="filiere">Filière</label>
                        <input
                            type="text"
                            id="filiere"
                            name="filiere"
                            value="<?= htmlspecialchars(isset($user['filiere']) ? $user['filiere'] : '') ?>"
                        >
                    </div>

                    <div class="champ">
                        <label for="niveau">Niveau</label>
                        <select id="niveau" name="niveau">
                            <option value="">Choisir</option>
                            <?php
                            $niveauActuel = strtoupper(isset($user['niveau']) ? $user['niveau'] : '');
                            $options = ['L1','L2','L3','M1','M2','Doctorat'];
                            foreach ($options as $opt) {
                                $selected = (strtoupper($opt) === $niveauActuel) ? 'selected' : '';
                                echo "<option value=\"$opt\" $selected>$opt</option>";
                            }
                            ?>
                        </select>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="/Application/index.php?page=profil&a=index" class="btn-secondary">Annuler</a>
                    <button type="submit" class="btn-primary">Enregistrer les modifications</button>
                </div>
            </div>

        </div>
        </form>

    </main>
    </div>
</body>
</html>