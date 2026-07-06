<?php
// $tache est injecté par le contrôleur via extract($donnees)
if (!isset($tache)) $tache = null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Tâche - Agenda Étudiant</title>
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
            <h1 class="page-title">Modifier la Tâche</h1>
            <a href="/Application/index.php?page=taches&a=index" class="btn-retour" style="text-decoration: none; padding: 10px 15px; background: #6344E7; color: #fff; border-radius: 8px;"> Retour </a>
        </div>
        
        <?php if (!$tache) { ?>
            <p style="margin-top: 20px; color: red;">Tâche introuvable.</p>
        <?php } else { ?>
            <div class="form-card" style="margin-top: 20px; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <form action="/Application/index.php?page=taches&a=update&id=<?= $tache['id_tache'] ?>" method="POST">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="nom_tache" style="display: block; margin-bottom: 8px; font-weight: 500;">Nom de la tâche</label>
                        <input type="text" id="nom_tache" name="nom_tache" value="<?= htmlspecialchars($tache['nom_tache']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                    </div>

                    <div class="form-row" style="display: flex; gap: 15px; margin-bottom: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label for="type_tache" style="display: block; margin-bottom: 8px; font-weight: 500;">Type de tâche</label>
                            <select name="type_tache" id="type_tache" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                                <option value="Devoir" <?= $tache['type_tache'] == 'Devoir' ? 'selected' : '' ?>>Devoir</option>
                                <option value="Personnel" <?= $tache['type_tache'] == 'Personnel' ? 'selected' : '' ?>>Personnel</option>
                                <option value="Projet" <?= $tache['type_tache'] == 'Projet' ? 'selected' : '' ?>>Projet</option>
                                <option value="Autre" <?= $tache['type_tache'] == 'Autre' ? 'selected' : '' ?>>Autre</option>
                            </select>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="priorite_tache" style="display: block; margin-bottom: 8px; font-weight: 500;">Priorité</label>
                            <select name="priorite_tache" id="priorite_tache" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                                <option value="Faible" <?= $tache['priorite_tache'] == 'Faible' ? 'selected' : '' ?>>Faible</option>
                                <option value="Moyenne" <?= $tache['priorite_tache'] == 'Moyenne' ? 'selected' : '' ?>>Moyenne</option>
                                <option value="Élevée" <?= $tache['priorite_tache'] == 'Élevée' ? 'selected' : '' ?>>Élevée</option>
                            </select>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label for="deadline_tache" style="display: block; margin-bottom: 8px; font-weight: 500;">Deadline</label>
                            <input type="date" id="deadline_tache" name="deadline_tache" value="<?= $tache['deadline_tache'] ?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="display: flex; align-items: center; gap: 8px; font-weight: 500; cursor: pointer;">
                            <input type="checkbox" name="tache_est_terminer" value="1" <?= $tache['tache_est_terminer'] ? 'checked' : '' ?> style="width: 18px; height: 18px;">
                            <span>Marquer comme terminée</span>
                        </label>
                    </div>

                    <div class="form-action" style="margin-top: 30px;">
                        <button type="submit" class="btn-ajouter" style="padding: 12px 24px; background: #6344E7; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Enregistrer les modifications</button>
                    </div>
                </form>
            </div>
        <?php } ?>

        </main>
    </div>
</body>
</html>
