<?php
// $taches est injecté par le contrôleur via extract($donnees)
if (!isset($taches)) $taches = [];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes tâches - Agenda Étudiant</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
    <link rel="stylesheet" href="/Application/Public/css/taches.css">
</head>

<body>
    <div class="app">
        <!-- SIDEBAR CENTRALISÉE -->
        <aside class="sidebar">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>

        <main class="main">
            <div class="page-header">
                <h1 class="page-title">Mes tâches</h1>
                <button class="btn-add" onclick="location.href='/Application/index.php?page=formulaire_ajout_tache&a=index'">
                    <i class="material-icons">add</i>
                    Ajouter une tâche
                </button>
            </div>

            <!-- KANBAN BOARD -->
            <div class="kanban-board">
                <!-- Colonne À Faire -->
                <div class="kanban-column" id="col-todo" data-status="0">
                    <div class="kanban-header">
                        <h2>À faire</h2>
                        <span class="badge"><?= count(array_filter($taches, function($t) { return !$t['tache_est_terminer']; })) ?></span>
                    </div>
                    <div class="kanban-list">
                        <?php foreach ($taches as $t): ?>
                            <?php if (!$t['tache_est_terminer']): ?>
                                <div class="task-card" data-id="<?= $t['id_tache'] ?>">
                                    <div class="task-card-header">
                                        <span class="tag type-tag"><?= htmlspecialchars($t['type_tache']) ?></span>
                                        <span class="tag priority-tag <?= strtolower($t['priorite_tache']) === 'élevée' ? 'urgent' : (strtolower($t['priorite_tache']) === 'moyenne' ? 'important' : 'easy') ?>">
                                            <?= htmlspecialchars($t['priorite_tache']) ?>
                                        </span>
                                    </div>
                                    <h3 class="task-title">
                                        <input type="checkbox" style="margin-right: 8px; cursor: pointer;" onclick="location.href='/Application/index.php?page=taches&a=toggle&id=<?= $t['id_tache'] ?>&status=1'">
                                        <?= htmlspecialchars($t['nom_tache']) ?>
                                    </h3>
                                    <div class="task-footer">
                                        <div class="task-date">
                                            <i class="material-icons">schedule</i>
                                            <?= date('d M Y', strtotime($t['deadline_tache'])) ?>
                                        </div>
                                        <div class="task-actions">
                                            <a href="/Application/index.php?page=formulaire_modification_tache&a=index&id=<?= $t['id_tache'] ?>" class="btn-icon btn-edit"><i class="material-icons">edit</i></a>
                                            <button type="button" class="btn-icon btn-delete" onclick="confirmDelete('<?= $t['id_tache'] ?>')"><i class="material-icons">delete</i></button>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Colonne Terminées -->
                <div class="kanban-column" id="col-done" data-status="1">
                    <div class="kanban-header">
                        <h2>Terminées</h2>
                        <span class="badge"><?= count(array_filter($taches, function($t) { return $t['tache_est_terminer']; })) ?></span>
                    </div>
                    <div class="kanban-list">
                        <?php foreach ($taches as $t): ?>
                            <?php if ($t['tache_est_terminer']): ?>
                                <div class="task-card completed" data-id="<?= $t['id_tache'] ?>">
                                    <div class="task-card-header">
                                        <span class="tag type-tag"><?= htmlspecialchars($t['type_tache']) ?></span>
                                        <span class="tag priority-tag <?= strtolower($t['priorite_tache']) === 'élevée' ? 'urgent' : (strtolower($t['priorite_tache']) === 'moyenne' ? 'important' : 'easy') ?>">
                                            <?= htmlspecialchars($t['priorite_tache']) ?>
                                        </span>
                                    </div>
                                    <h3 class="task-title">
                                        <input type="checkbox" checked style="margin-right: 8px; cursor: pointer;" onclick="location.href='/Application/index.php?page=taches&a=toggle&id=<?= $t['id_tache'] ?>&status=0'">
                                        <?= htmlspecialchars($t['nom_tache']) ?>
                                    </h3>
                                    <div class="task-footer">
                                        <div class="task-date">
                                            <i class="material-icons">schedule</i>
                                            <?= date('d M Y', strtotime($t['deadline_tache'])) ?>
                                        </div>
                                        <div class="task-actions">
                                            <a href="/Application/index.php?page=formulaire_modification_tache&a=index&id=<?= $t['id_tache'] ?>" class="btn-icon btn-edit"><i class="material-icons">edit</i></a>
                                            <button type="button" class="btn-icon btn-delete" onclick="confirmDelete('<?= $t['id_tache'] ?>')"><i class="material-icons">delete</i></button>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- SCRIPT SORTABLE JS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const listTodo = document.querySelector('#col-todo .kanban-list');
            const listDone = document.querySelector('#col-done .kanban-list');

            const commonOptions = {
                group: 'tasks',
                animation: 150,
                ghostClass: 'sortable-ghost',
                dragClass: 'sortable-drag',
                onEnd: function (evt) {
                    const itemEl = evt.item;  // L'élément déplacé
                    const toEl = evt.to;      // La liste de destination
                    const fromEl = evt.from;  // La liste de départ

                    if (toEl !== fromEl) {
                        const taskId = itemEl.getAttribute('data-id');
                        // Le statut de destination (0 pour À faire, 1 pour Terminé)
                        const newStatus = toEl.closest('.kanban-column').getAttribute('data-status');
                        
                        // Si on déplace vers terminées, on ajoute la classe completed
                        if(newStatus === '1') {
                            itemEl.classList.add('completed');
                        } else {
                            itemEl.classList.remove('completed');
                        }

                        // Mettre à jour les badges (compteurs)
                        updateBadges();

                        // Envoi AJAX pour sauvegarder en DB
                        fetch(`/Application/index.php?page=taches&a=toggle_ajax&id=${taskId}&status=${newStatus}`)
                        .then(response => response.json())
                        .then(data => {
                            if(data.status === 'success') {
                                if(typeof showToast === 'function') {
                                    showToast("Statut mis à jour !");
                                }
                            } else {
                                alert("Erreur lors de la sauvegarde.");
                            }
                        })
                        .catch(err => console.error(err));
                    }
                }
            };

            Sortable.create(listTodo, commonOptions);
            Sortable.create(listDone, commonOptions);
        });

        function updateBadges() {
            document.querySelector('#col-todo .badge').innerText = document.querySelectorAll('#col-todo .task-card').length;
            document.querySelector('#col-done .badge').innerText = document.querySelectorAll('#col-done .task-card').length;
        }

        function confirmDelete(id) {
            confirmDeleteSwal('/Application/index.php?page=taches&a=supprimer&id=' + id);
        }
    </script>
</body>

</html>