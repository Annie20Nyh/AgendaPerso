<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Événements - Agenda Étudiant</title>
    <link rel="stylesheet" href="/Application/Public/css/evenements.css">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
</head>
<body>
    <div class="app">
        <!-- --------------------------------------------------------------SIDEBAR------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
        <aside class="sidebar">
            <div class="logo">
                <div class="logo-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10.5V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4.5"></path><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path><path d="m9 16 2 2 4-4"></path></svg></div>
                <div class="logo-text">Agenda<br>Étudiant</div>
            </div>
            <ul class="menu">
                <li>
                    <a href="/Application/index.php?page=accueil&a=index" class="menu-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Accueil</span>
                    </a>
                </li>
                <li>
                    <a href="/Application/index.php?page=calendrier&a=index" class="menu-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Calendrier</span>
                    </a>
                </li>
                <li>
                    <a href="/Application/index.php?page=taches&a=index" class="menu-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                        <span>Tâches</span>
                    </a>
                </li>
                <li>
                    <a href="/Application/index.php?page=evenements&a=index" class="menu-item active">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"></path>
                        </svg>
                        <span>Événements</span>
                    </a>
                </li>
                <li>
                    <a href="/Application/index.php?page=notifications&a=index" class="menu-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span>Notifications</span>
                    </a>
                </li>
                <li>
                    <a href="/Application/index.php?page=statistiques&a=index" class="menu-item">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="20" x2="18" y2="10"></line>
                            <line x1="12" y1="20" x2="12" y2="4"></line>
                            <line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg><span>Statistiques</span></a></li>
                <li><a href="/Application/index.php?page=profil&a=index" class="menu-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg><span>Profil</span></a></li>
            </ul>
            <div class="nav nav-bottom">
                <a href="/Application/index.php?page=parametre&a=index" class="menu-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg><span>Paramètres</span></a>
                <a href="/Application/index.php?page=deconnexion&a=index" class="menu-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg><span>Déconnexion</span></a>
            </div>
        </aside>
        <main class="main">

        <div class="header">
            <h1 class="page-title">Modifier Evenement</h1>
            <a href="/Application/index.php?page=evenements&a=index" class="btn-retour"> Retour </a>
        </div>
        
        <div class="form-card">
            <form action="/Application/index.php?page=evenements&a=update&id=<?= isset($event['id_evenement']) ? htmlspecialchars($event['id_evenement']) : '' ?>" method="POST">
                <div class="form-group">
                    <label for="titre_evt">Titre de l'evenement</label>
                    <input type="text" id="titre_evt" name="titre_evt" placeholder="Ex: Examen PHP, cours TEC" required value="<?= isset($event['titre_evt']) ? htmlspecialchars($event['titre_evt']) : '' ?>">
                </div>

                
                <div class="form-row">
                    <div class="form-group">
                        <label for="date_evt">Date</label>
                        <input type="date" id="date_evt" name="date_evt" required value="<?= isset($event['date_evt']) ? htmlspecialchars($event['date_evt']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label for="heure_debut_evt">Heure debut</label>
                        <input type="time" id="heure_debut_evt" name="heure_debut_evt" required value="<?= isset($event['heure_debut_evt']) ? htmlspecialchars($event['heure_debut_evt']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label for="heure_fin_evt">Heure fin</label>
                        <input type="time" id="heure_fin_evt" name="heure_fin_evt" required value="<?= isset($event['heure_fin_evt']) ? htmlspecialchars($event['heure_fin_evt']) : '' ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="lieu_evt">Lieu de l'evenement</label>
                    <input type="text" id="lieu_evt" name="lieu_evt" required value="<?= isset($event['lieu_evt']) ? htmlspecialchars($event['lieu_evt']) : '' ?>">
                </div>
                <div class="form-group">
                    <label for="categorie_evt">Categorie de l'evenement</label>
                    <select name="categorie_evt" id="categorie_evt" required>
                        <option value="">-- Choisir --</option>
                        <option value="Cours" <?= (isset($event['categorie_evt']) && $event['categorie_evt'] == 'Cours') ? 'selected' : '' ?>>Cours</option>
                        <option value="Examen" <?= (isset($event['categorie_evt']) && $event['categorie_evt'] == 'Examen') ? 'selected' : '' ?>>Examen</option>
                        <option value="Projet" <?= (isset($event['categorie_evt']) && $event['categorie_evt'] == 'Projet') ? 'selected' : '' ?>>Projet</option>
                        <option value="Rendez-vous" <?= (isset($event['categorie_evt']) && $event['categorie_evt'] == 'Rendez-vous') ? 'selected' : '' ?>>Rendez-vous</option>
                    </select>
                </div>
                <div class="form-action">
                    <button type="submit" class="btn-ajouter">Mettre à jour l'evenement</button>
                </div>
                
            </form>
        </div>

    </main>
    </div>
</body>
</html>