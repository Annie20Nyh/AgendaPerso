<?php
require_once __DIR__ . '/../Config/Database.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$uid = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

$nb_taches_terminees = 0;
$nb_taches_en_cours  = 0;
$nb_taches_en_retard = 0;
$nb_taches_a_faire   = 0;
$taches_par_jour     = [0, 0, 0, 0, 0, 0, 0]; // 0=Lun … 6=Dim

if ($uid) {
    try {
        $bdd   = Database::getConnexion();
        $today = date('Y-m-d');

        $stmt = $bdd->prepare("SELECT COUNT(*) FROM TACHE WHERE idEtudiant = :id AND tacheEstTerminer = 1");
        $stmt->execute([':id' => $uid]);
        $nb_taches_terminees = (int)$stmt->fetchColumn();

        $stmt = $bdd->prepare("SELECT COUNT(*) FROM TACHE WHERE idEtudiant = :id AND tacheEstTerminer = 0 AND deadlineTache >= :today");
        $stmt->execute([':id' => $uid, ':today' => $today]);
        $nb_taches_en_cours = (int)$stmt->fetchColumn();

        $stmt = $bdd->prepare("SELECT COUNT(*) FROM TACHE WHERE idEtudiant = :id AND tacheEstTerminer = 0 AND deadlineTache < :today");
        $stmt->execute([':id' => $uid, ':today' => $today]);
        $nb_taches_en_retard = (int)$stmt->fetchColumn();

        $stmt = $bdd->prepare("SELECT COUNT(*) FROM TACHE WHERE idEtudiant = :id AND tacheEstTerminer = 0");
        $stmt->execute([':id' => $uid]);
        $nb_taches_a_faire = (int)$stmt->fetchColumn();

        // Tâches de la semaine en cours, groupées par deadline
        $monday = date('Y-m-d', strtotime('monday this week'));
        $sunday = date('Y-m-d', strtotime('sunday this week'));
        $stmt   = $bdd->prepare(
            "SELECT DAYOFWEEK(deadlineTache) AS dow, COUNT(*) AS cnt
             FROM TACHE
             WHERE idEtudiant = :id AND deadlineTache BETWEEN :monday AND :sunday
             GROUP BY DAYOFWEEK(deadlineTache)"
        );
        $stmt->execute([':id' => $uid, ':monday' => $monday, ':sunday' => $sunday]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // DAYOFWEEK MySQL : 1=Dim, 2=Lun … 7=Sam → remap vers 0=Lun … 6=Dim
        $dow_map = [2 => 0, 3 => 1, 4 => 2, 5 => 3, 6 => 4, 7 => 5, 1 => 6];
        foreach ($rows as $r) {
            $taches_par_jour[$dow_map[(int)$r['dow']]] = (int)$r['cnt'];
        }

    } catch (Exception $e) {
        error_log('statistiques.php: ' . $e->getMessage());
    }
}

$total_taches = $nb_taches_terminees + $nb_taches_a_faire;
$productivite = $total_taches > 0 ? round(($nb_taches_terminees / $total_taches) * 100) : 0;
$max_jour     = max($taches_par_jour) ?: 1;
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Agenda Étudiant</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
    <link rel="stylesheet" href="/Application/Public/css/statistiques.css">
</head>

<body>
    <div class="app">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>

        <!-- Main Content -->
        <main class="main">
            <div class="page-header">
                <h1 class="page-title">Statistiques</h1>
            </div>

            <!-- Cartes de chiffres -->
            <div class="stats-cards">
                <div class="stat-card completed">
                    <div class="stat-card-title">Tâches terminées</div>
                    <div class="stat-card-value"><?= $nb_taches_terminees ?></div>
                </div>
                <div class="stat-card in-progress">
                    <div class="stat-card-title">Tâches en cours</div>
                    <div class="stat-card-value"><?= $nb_taches_en_cours ?></div>
                </div>
                <div class="stat-card to-do">
                    <div class="stat-card-title">Tâches à faire</div>
                    <div class="stat-card-value"><?= $nb_taches_a_faire ?></div>
                </div>
                <div class="stat-card late">
                    <div class="stat-card-title">Tâches en retard</div>
                    <div class="stat-card-value"><?= $nb_taches_en_retard ?></div>
                </div>
            </div>

            <!-- Graphiques -->
            <div class="stats-content">
                <!-- Graphique barre : tâches par deadline cette semaine -->
                <div class="chart-container">
                    <h3 class="chart-title">Deadlines cette semaine</h3>
                    <?php $jours_labels = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim']; ?>
                    <div class="bar-chart">
                        <?php foreach ($jours_labels as $idx => $jour): ?>
                            <?php
                                $val     = $taches_par_jour[$idx];
                                $hauteur = round(($val / $max_jour) * 100);
                                if ($hauteur < 5 && $val > 0) $hauteur = 8;
                            ?>
                            <div class="bar-container">
                                <div class="bar-label"><?= $jour ?></div>
                                <div class="bar" style="height: <?= $hauteur ?>%;">
                                    <span class="bar-value"><?= $val ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($total_taches === 0): ?>
                        <p style="text-align:center;color:#999;margin-top:14px;font-size:13px;">Aucune tâche enregistrée.</p>
                    <?php endif; ?>
                </div>

                <!-- Graphique anneau : productivité -->
                <div class="productivity-container">
                    <h3 class="productivity-title">Productivité globale</h3>
                    <div style="position:relative; width:160px; height:160px; margin:0 auto 16px;">
                        <canvas id="donutStat" width="160" height="160"></canvas>
                        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;">
                            <div style="font-size:26px;font-weight:700;color:#4318FF;"><?= $productivite ?>%</div>
                        </div>
                    </div>
                    <div class="productivity-text">
                        Terminées : <span class="productivity-highlight"><?= $nb_taches_terminees ?></span> /
                        Total : <span class="productivity-highlight"><?= $total_taches ?></span>
                    </div>
                    <div style="margin-top:14px;font-size:13px;color:#555;display:flex;flex-direction:column;gap:6px;">
                        <span><span style="display:inline-block;width:12px;height:12px;background:#4CAF50;border-radius:50%;margin-right:6px;"></span>Terminées : <?= $nb_taches_terminees ?></span>
                        <span><span style="display:inline-block;width:12px;height:12px;background:#FF9800;border-radius:50%;margin-right:6px;"></span>En cours : <?= $nb_taches_en_cours ?></span>
                        <span><span style="display:inline-block;width:12px;height:12px;background:#F44336;border-radius:50%;margin-right:6px;"></span>En retard : <?= $nb_taches_en_retard ?></span>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('donutStat').getContext('2d');
        const terminees = <?= $nb_taches_terminees ?>;
        const en_cours  = <?= $nb_taches_en_cours ?>;
        const en_retard = <?= $nb_taches_en_retard ?>;
        const total     = terminees + en_cours + en_retard;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Terminées', 'En cours', 'En retard'],
                datasets: [{
                    data:            total > 0 ? [terminees, en_cours, en_retard] : [1],
                    backgroundColor: total > 0 ? ['#4CAF50', '#ddff00', '#F44336'] : ['#E0E0E0'],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend:  { display: false },
                    tooltip: { enabled: total > 0 }
                },
                animation: { animateRotate: true }
            }
        });
    </script>
</body>

</html>