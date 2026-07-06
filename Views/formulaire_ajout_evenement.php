<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvel Événement - Agenda Étudiant</title>
    <link rel="stylesheet" href="/Application/Public/css/evenements.css">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
</head>
<body>
    <div class="app">
        <!-- SIDEBAR CENTRALISÉE -->

        <!-- <form action="index.php?action=rechercher" method="GET">
    <input type="text" name="motcle" placeholder="Rechercher...">
    <button type="submit">Rechercher</button>
</form> -->

        <aside class="sidebar">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>
        <main class="main">

        <div class="header">
            <h1 class="page-title">Nouvel Événement</h1>
                    
        </div>
        
        <div class="form-card">
            <form action="/Application/index.php?page=evenements&a=store" method="POST" id="form-evt">
                <button type="submit" class="btn-ajouter"> Retour</button>
                <div class="form-group">
                    <label for="titre_evt">Titre de l'événement</label>
                    <input type="text" id="titre_evt" name="titre_evt" placeholder="Ex: Examen PHP, cours TEC" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="date_evt">Date</label>
                        <input type="date" id="date_evt" name="date_evt" required>
                    </div>
                    <div class="form-group">
                        <label for="heure_debut_evt">Heure de début</label>
                        <input type="time" id="heure_debut_evt" name="heure_debut_evt" required>
                    </div>
                    <div class="form-group">
                        <label for="heure_fin_evt">Heure de fin</label>
                        <input type="time" id="heure_fin_evt" name="heure_fin_evt" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="lieu_evt">Lieu de l'événement</label>
                    <input type="text" id="lieu_evt" name="lieu_evt" required>
                </div>
                <div class="form-group">
                    <label for="categorie_evt">Catégorie</label>
                    <select name="categorie_evt" id="categorie_evt" required>
                        <option value="">-- Choisir --</option>
                        <option value="Cours">Cours</option>
                        <option value="Examen">Examen</option>
                        <option value="Projet">Projet</option>
                        <option value="Rendez-vous">Rendez-vous</option>
                    </select>
                </div>
                <div class="form-action">
                    <a href="/Application/index.php?page=evenements&a=index" class="btn-retour"> enregistrement </a>

                </div>
            </form>
        </div>



        
    </main>
    </div>

    <script>
        // Validation : heure de fin doit être après heure de début
        document.getElementById('form-evt').addEventListener('submit', function(e) {
            const debut = document.getElementById('heure_debut_evt').value;
            const fin   = document.getElementById('heure_fin_evt').value;
            if (debut && fin && fin <= debut) {
                e.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: 'Heure invalide', text: "L'heure de fin doit être après l'heure de début." });
                } else {
                    alert("L'heure de fin doit être après l'heure de début.");
                }
            }
        });
    </script>
</body>
</html>