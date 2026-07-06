<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$successMessage = isset($_SESSION['success']) ? $_SESSION['success'] : null;
$old = isset($_SESSION['old']) ? $_SESSION['old'] : [];
$erreur = isset($_SESSION['erreur']) ? $_SESSION['erreur'] : null;
unset($_SESSION['success'], $_SESSION['erreur'], $_SESSION['old']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Étudiant - Connexion</title>
    <link rel="stylesheet" href="/Application/Public/css/formulaire_connexion.css">
    <!-- Intégration de la police Inter pour un rendu moderne -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>

    <main class="container">
        
        <div class="card">
            <!-- En-tête de l'application -->
            <header class="app-header">
                <div class="logo-icon">
                    <!-- Icône calendrier simplifiée -->
                    <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                        <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm-2-7h-5v5h5v-5z"/>
                    </svg>
                </div>
                <div class="app-info">
                    <h2>Agenda Étudiant</h2>
                    <p>Organisez votre temps, atteignez vos objectifs.</p>
                </div>
            </header>

            <!-- Contenu principal divisé en deux colonnes -->
            <div class="card-content">
                
                <!-- Colonne Gauche : Illustration -->
                <div class="illustration-side">
                    <!-- Remplacer src par votre image (ex: un fichier SVG ou PNG) -->
                    <img src="/Application/Public/image/img.png" alt="Étudiant qui travaille" class="promo-img">
                </div>

                <!-- Colonne Droite : Formulaire -->
                <div class="form-side">
                    <form class="login-form" action="/Application/index.php?page=formulaire_connexion&a=submit" method="POST">
                        <h3>Connexion</h3>

                        <?php if (!empty($successMessage)): ?>
                            <div class="message-alert success"><?php echo htmlspecialchars($successMessage); ?></div>
                        <?php endif; ?>
                        <?php if (!empty($erreur)): ?>
                            <div class="message-alert erreur"><?php echo htmlspecialchars($erreur); ?></div>
                        <?php endif; ?>

                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="exemple@mail.com" required value="<?php echo htmlspecialchars(isset($old['email']) ? $old['email'] : ''); ?>">
                        </div>

                        <div class="input-group">
                            <label for="password">Mot de passe</label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" placeholder="••••••••••••" required>
                                <button type="button" class="toggle-password" aria-label="Afficher le mot de passe">
                                    <!-- Icône œil simplifiée -->
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox">
                                <span>Se souvenir de moi</span>
                            </label>
                            <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                        </div>

                        <button type="submit" class="submit-btn">Se connecter</button>

                        <p class="signup-redirect">
                            Pas encore de compte ? <a href="/Application/index.php?page=formulaire_inscription&a=index">Créer un compte</a>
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
            togglePasswordBtn.style.color = isPassword ? '#6344E7' : '#888888';
        });
    });
</script>

</body>
</html>
