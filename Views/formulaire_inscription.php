<?php
// inscription.php
// Page d'inscription, même logique que connexion.php pour les messages

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header('Location: /Application/index.php?page=accueil&a=index');
    exit;
}

$erreur = isset($_SESSION['erreur']) ? $_SESSION['erreur'] : null;
$success = isset($_SESSION['success']) ? $_SESSION['success'] : null;
$old = isset($_SESSION['old']) ? $_SESSION['old'] : [];
unset($_SESSION['erreur'], $_SESSION['success'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Étudiant - Inscription</title>
    <link rel="stylesheet" href="/Application/Public/css/formulaire_connexion.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <main class="container">

        <div class="card">
            <header class="app-header">
                <div class="app-info">
                    <h2>Agenda Étudiant</h2>
                    <p>Créez votre compte pour commencer.</p>
                </div>
            </header>

            <div class="card-content">

                <div class="illustration-side">
                    <img src="/Application/Public/image/img.png" alt="Étudiant qui travaille" class="promo-img">
                </div>

                <div class="form-side">
                    <form class="signup-form" action="/Application/index.php?page=formulaire_inscription&a=submit" method="POST">
                        <h3>Créer un compte</h3>

                        <?php if ($erreur): ?>
                            <div class="message-alert erreur"><?php echo htmlspecialchars($erreur); ?></div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                            <div class="message-alert success"><?php echo htmlspecialchars($success); ?></div>
                        <?php endif; ?>

                        <div class="input-group">
                            <label for="nom">Nom complet</label>
                            <input type="text" id="nom" name="nom" placeholder="Sylva Rakoto" required value="<?php echo htmlspecialchars(isset($old['nom']) ? $old['nom'] : ''); ?>">
                        </div>

                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="exemple@mail.com" required value="<?php echo htmlspecialchars(isset($old['email']) ? $old['email'] : ''); ?>">
                        </div>

                        <div class="input-group">
                            <label for="telephone">Téléphone</label>
                            <input type="tel" id="telephone" name="telephone" placeholder="0102030405" required value="<?php echo htmlspecialchars(isset($old['telephone']) ? $old['telephone'] : ''); ?>">
                        </div>

                        <div class="input-group">
                            <label for="universite">Université</label>
                            <input type="text" id="universite" name="universite" placeholder="Université de ..." required value="<?php echo htmlspecialchars(isset($old['universite']) ? $old['universite'] : ''); ?>">
                        </div>

                        <div class="input-group">
                            <label for="filiere">Filière</label>
                            <input type="text" id="filiere" name="filiere" placeholder="Informatique, Gestion..." required value="<?php echo htmlspecialchars(isset($old['filiere']) ? $old['filiere'] : ''); ?>">
                        </div>

                        <div class="input-group">
                            <label for="niveau">Niveau</label>
                            <input type="text" id="niveau" name="niveau" placeholder="Licence 1, Master 2..." required value="<?php echo htmlspecialchars(isset($old['niveau']) ? $old['niveau'] : ''); ?>">
                        </div>

                        <div class="input-group">
                            <label for="password">Mot de passe</label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" placeholder="6 caractères minimum" required minlength="6">
                                <button type="button" class="toggle-password" aria-label="Afficher le mot de passe">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="input-group">
                            <label for="confirm_password">Confirmer le mot de passe</label>
                            <div class="password-wrapper">
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Retapez le mot de passe" required minlength="6">
                            </div>
                        </div>

                        <button type="submit" class="submit-btn">Créer mon compte</button>

                        <p class="signup-redirect">
                            Déjà un compte ? <a href="/Application/index.php?page=formulaire_connexion&a=index">Se connecter</a>
                        </p>
                    </form>
                </div>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.querySelector('.toggle-password');

            togglePasswordBtn.addEventListener('click', () => {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                togglePasswordBtn.style.color = isPassword ? '#3B9DF4' : '#888888';
            });
        });
    </script>

</body>

</html>


