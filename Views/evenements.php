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
        <!-- SIDEBAR CENTRALISÉE -->
        <aside class="sidebar">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>
        <main class="main">
            <?php
            // $evenements est injecté par le contrôleur via extract($donnees)
            if (!isset($evenements)) $evenements = [];
            ?>
            <div class="page-header">
                <h1 class="page-title">Mes événements</h1>
                <button class="btn-add" onclick="location.href='/Application/index.php?page=formulaire_ajout_evenement&a=index'">+ Ajouter un événement</button>
            </div>
            
            <div class="table-container">
                <table class="events-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Lieu</th>
                            <th>Catégorie</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($evenements)) { ?>
                            <tr>
                                <td colspan="6">Aucun événement</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($evenements as $e) { ?>
                            <tr>
                                <td><?= htmlspecialchars($e['titre_evt']) ?></td>
                                <td><?= $e['date_evt'] ?></td>
                                <td><?= $e['heure_debut_evt'] ?> - <?= $e['heure_fin_evt'] ?></td>
                                <td><?= htmlspecialchars($e['lieu_evt']) ?></td>
                                <td><?= $e['categorie_evt'] ?></td>
                                <td>
                                    <!-- Modifier -->
                                    <a href="/Application/index.php?page=formulaire_modification_evenement&a=index&id=<?= $e['id_evenement'] ?>">Modifier</a>

                                    <!-- Supprimer -->
                                    <button type="button" style="border:none;background:none;color:#F44336;cursor:pointer;text-decoration:underline;font-size:14px;"
                                            onclick="confirmDeleteSwal('/Application/index.php?page=evenements&a=supprimer&id=<?= $e['id_evenement'] ?>')">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>

                </table>
            </div>
        </main>
    </div>
</body>
</html>