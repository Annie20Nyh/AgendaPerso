<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Tâches - Agenda Étudiant</title>
    <link rel="stylesheet" href="/Application/Public/css/taches.css">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
</head>
<body>
    <div class="app">
        <!-- SIDEBAR CENTRALISÉE -->
        <aside class="sidebar">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>
        <main class="main">

        <div class="header">
            <h1 class="page-title">Nouvelle Tâche</h1>
            <a href="/Application/index.php?page=taches&a=index" class="btn-retour" style="text-decoration: none; padding: 10px 15px; background: #6344E7; color: #fff; border-radius: 8px;"> Retour </a>
        </div>
        
        <div class="form-card" style="margin-top: 20px; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <form action="/Application/index.php?page=taches&a=store" method="POST">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="nom_tache" style="display: block; margin-bottom: 8px; font-weight: 500;">Nom de la tâche</label>
                    <input type="text" id="nom_tache" name="nom_tache" placeholder="Ex: Réviser le cours de Java" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                </div>

                <div class="form-row" style="display: flex; gap: 15px; margin-bottom: 20px;">



                <div class="form-group" style="flex: 1;">
                        <label for="priorite_tache" style="display: block; margin-bottom: 8px; font-weight: 500;">Priorité</label>
                        <select name="priorite_tache" id="priorite_tache" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                            <option value="">-- Choisir --</option>
                            <option value="Faible">Faible</option>
                            <option value="Moyenne">Moyenne</option>
                            <option value="Élevée">Élevée</option>
                        </select>
                    </div>


                    
                    <div class="form-group" style="flex: 1;">
                        <label for="type_tache" style="display: block; margin-bottom: 8px; font-weight: 500;">Type de tâche</label>
                        <select name="type_tache" id="type_tache" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                            <option value="">-- Choisir --</option>
                            <option value="Devoir">Devoir</option>
                            <option value="Personnel">Personnel</option>
                            <option value="Projet">Projet</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label for="deadline_tache" style="display: block; margin-bottom: 8px; font-weight: 500;">Deadline</label>
                        <input type="date" id="deadline_tache" name="deadline_tache" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                    </div>
                </div>

                <div class="form-action" style="margin-top: 30px;">
                    <button type="submit" class="btn-ajouter" style="padding: 12px 24px; background: #6344E7; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Enregistrer la tâche</button>
                </div>
            </form>
        </div>

        </main>
    </div>
</body>
</html>
