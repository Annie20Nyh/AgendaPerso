<?php

if (isset($_SESSION['user_id'])) {
    header('Location: accueil.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Personnel - Organisez votre vie</title>
    <link rel="stylesheet" href="/Application/Public/css/presentation.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <img src="/Application/Public/image/img.png" alt="Agenda Personnel" class="logo-img" width="25px">
                <!-- <span class="logo-text">Agenda <strong>Personnel</strong></span> -->
               
            </div>
            <ul class="nav-links">
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#fonctionnalites">Fonctionnalités</a></li>
                <li><a href="#apropos">À propos</a></li>
                <!-- <li><a href="#contact">Contact</a></li> -->
            </ul>
            <a href="/Application/index.php?page=formulaire_connexion&a=index" class="btn-connect">Se connecter</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="accueil">
        <div class="container hero-content">
            <div class="hero-text">
                <h1>Bienvenue sur <span class="highlight">Agenda Personnel</span></h1>
                <p class="hero-description">Votre agenda personnel intelligent pour organiser vos journées, gérer vos tâches et atteindre vos objectifs en toute simplicité.</p>
                <a href="/Application/index.php?page=formulaire_inscription&a=index" class="btn-primary">Créer un compte →</a>
                <p class="security-note">✓ Vos données sont sécurisées et 100% confidentielles.</p>
            </div>
            <div class="hero-image">
                <img src="/Application/Public/image/img.png" alt="Calendar Illustration" class="calendar-img">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="fonctionnalites">
        <div class="container">
            <div class="section-header">
                <p class="section-label">FONCTIONNALITÉS</p>
                <h2>Tout ce dont vous avez besoin<br>pour rester <span class="highlight">organisé</span></h2>
            </div>

            <div class="features-grid">
                <!-- Feature 1 -->
                <div class="feature-card">
                    <div class="icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <h3>Planifiez facilement</h3>
                    <p>Organisez vos cours, réunions et évènements en quelques clics.</p>
                    <!-- <div class="feature-line blue"></div> -->
                </div>

                <!-- Feature 2 -->
                <div class="feature-card">
                    <div class="icon">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <h3>Rappels intelligents</h3>
                    <p>Recevez des notifications pour ne rien oublier.</p>
                    <!-- <div class="feature-line green"></div> -->
                </div>

                <!-- Feature 3 -->
                <div class="feature-card">
                    <div class="icon">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <h3>Suivi des tâches</h3>
                    <p>Créez, gérez et suivez vos tâches quotidiennes efficacement.</p>
                    <!-- <div class="feature-line orange"></div> -->
                </div>

                <!-- Feature 4 -->
                <div class="feature-card">
                    <div class="icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h3>Réussissez vos objectifs</h3>
                    <p>Restez motivé et suivez vos progrès jour après jour.</p>
                    <!-- <div class="feature-line purple"></div> -->
                </div>
            </div>

            <button class="btn-secondary">Découvrir toutes les fonctionnalités →</button>
        </div>
    </section>

    <!-- ABOUT / VALUES SECTION -->
    <section class="about-values bg-light" id="apropos">
        <div class="container split-section">
            <!-- Notre Histoire -->
            <div class="our-story animate-on-scroll">
                <span class="section-subtitle">NOTRE HISTOIRE</span>
                <h2>Une mission née d'une conviction</h2>
                <p>Agenda Personnel a été créé par des étudiants convaincus que la réussite ne devrait jamais dépendre du hasard ou du désordre, mais d'une organisation simple et accessible à tous.</p>
                <p>Notre mission est claire : donner à chaque étudiant les outils nécessaires pour planifier ses journées, suivre ses tâches et atteindre ses objectifs sereinement.</p>
                <blockquote class="quote">"S'organiser, c'est déjà réussir."</blockquote>
            </div>

            <!-- Nos Valeurs -->
            <div class="our-values">
                <span class="section-subtitle animate-on-scroll">NOS VALEURS</span>
                <div class="values-grid">
                    <div class="value-card animate-on-scroll delay-100">
                        <div class="value-icon float-anim" style="animation-delay: 0s;"><i class="fa-solid fa-handshake"></i></div>
                        <div class="value-text">
                            <h4>Accompagnement</h4>
                            <p>Nous sommes à chaque étape de votre organisation quotidienne.</p>
                        </div>
                    </div>
                    <div class="value-card animate-on-scroll delay-200">
                        <div class="value-icon float-anim" style="animation-delay: 0.5s;"><i class="fa-solid fa-shield-halved"></i></div>
                        <div class="value-text">
                            <h4>Confiance</h4>
                            <p>Vos données restent sécurisées et confidentielles.</p>
                        </div>
                    </div>
                    <div class="value-card animate-on-scroll delay-300">
                        <div class="value-icon float-anim" style="animation-delay: 1s;"><i class="fa-solid fa-lightbulb"></i></div>
                        <div class="value-text">
                            <h4>Innovation</h4>
                            <p>Nous simplifions votre organisation grâce à des outils intelligents.</p>
                        </div>
                    </div>
                    <div class="value-card animate-on-scroll delay-400">
                        <div class="value-icon float-anim" style="animation-delay: 1.5s;"><i class="fa-solid fa-scale-balanced"></i></div>
                        <div class="value-text">
                            <h4>Simplicité</h4>
                            <p>Une interface claire, accessible à tous, sans complexité inutile.</p>
                        </div>
                    </div>
                    <div class="value-card full-width animate-on-scroll delay-100">
                        <div class="value-icon float-anim" style="animation-delay: 2s;"><i class="fa-solid fa-trophy"></i></div>
                        <div class="value-text">
                            <h4>Réussite</h4>
                            <p>Votre réussite est notre plus grande fierté.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2026 Agenda Personnel. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        // Animation au scroll pour la section À propos / Valeurs
        const animatedEls = document.querySelectorAll('.animate-on-scroll');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15
        });
        animatedEls.forEach(el => observer.observe(el));
    </script>
</body>

</html>