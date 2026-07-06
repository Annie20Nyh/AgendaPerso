
<?php
// Récupération des données réelles depuis la base de données
require_once __DIR__ . '/../Config/Database.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$uid = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

$nb_evenements_mois = 0;
$nb_taches_terminees = 0;
$nb_taches_en_cours = 0;
$nb_taches_en_retard = 0;
$taches_recentes = [];
$evenements_a_venir = [];

if ($uid) {
    try {
        $bdd = Database::getConnexion();
        $today = date('Y-m-d');
        $debut_mois = date('Y-m-01');
        $fin_mois   = date('Y-m-t');

        // Événements du mois en cours
        $stmt = $bdd->prepare("SELECT COUNT(*) FROM EVENEMENT WHERE idEtudiant = :id AND DATE(dateHeureDebutEvent) BETWEEN :debut AND :fin");
        $stmt->execute([':id' => $uid, ':debut' => $debut_mois, ':fin' => $fin_mois]);
        $nb_evenements_mois = (int)$stmt->fetchColumn();

        // Tâches terminées ce mois
        $stmt = $bdd->prepare("SELECT COUNT(*) FROM TACHE WHERE idEtudiant = :id AND tacheEstTerminer = 1 AND deadlineTache BETWEEN :debut AND :fin");
        $stmt->execute([':id' => $uid, ':debut' => $debut_mois, ':fin' => $fin_mois]);
        $nb_taches_terminees = (int)$stmt->fetchColumn();

        // Tâches en cours (non terminées, deadline >= aujourd'hui)
        $stmt = $bdd->prepare("SELECT COUNT(*) FROM TACHE WHERE idEtudiant = :id AND tacheEstTerminer = 0 AND deadlineTache >= :today");
        $stmt->execute([':id' => $uid, ':today' => $today]);
        $nb_taches_en_cours = (int)$stmt->fetchColumn();

        // Tâches en retard (non terminées, deadline < aujourd'hui)
        $stmt = $bdd->prepare("SELECT COUNT(*) FROM TACHE WHERE idEtudiant = :id AND tacheEstTerminer = 0 AND deadlineTache < :today");
        $stmt->execute([':id' => $uid, ':today' => $today]);
        $nb_taches_en_retard = (int)$stmt->fetchColumn();

        // 4 tâches les plus proches (non terminées) — avec alias pour la vue
        $stmt = $bdd->prepare("SELECT idTache AS id_tache, nomTache AS nom_tache, typeTache AS type_tache, prioriteTache AS priorite_tache, deadlineTache AS deadline_tache, tacheEstTerminer AS tache_est_terminer FROM TACHE WHERE idEtudiant = :id AND tacheEstTerminer = 0 ORDER BY deadlineTache ASC LIMIT 4");
        $stmt->execute([':id' => $uid]);
        $taches_recentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 4 prochains événements — avec alias pour la vue
        $stmt = $bdd->prepare("SELECT idEvent, titreEvent, typeEvent, dateHeureDebutEvent, lieuEvent FROM EVENEMENT WHERE idEtudiant = :id AND dateHeureDebutEvent >= NOW() ORDER BY dateHeureDebutEvent ASC LIMIT 4");
        $stmt->execute([':id' => $uid]);
        $evenements_a_venir = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        error_log('accueil.php error: ' . $e->getMessage());
    }
}

$mois_fr_noms = ["Janvier","Février","Mars","Avril","Mai","Juin","Juillet","Août","Septembre","Octobre","Novembre","Décembre"];
$jours_fr_noms = ["Dim","Lun","Mar","Mer","Jeu","Ven","Sam"];

// Préparer les événements pour le calendrier JavaScript
$events_js = [];
foreach ($evenements_a_venir as $ev) {
    $events_js[] = [
        'date' => date('Y-m-d', strtotime($ev['dateHeureDebutEvent'])),
        'title' => $ev['titreEvent'],
        'type'  => strtolower($ev['typeEvent']),
    ];
}
// Aussi charger tous les événements du mois pour le calendrier
try {
    if ($uid) {
        $bdd = Database::getConnexion();
        $stmt = $bdd->prepare("SELECT * FROM EVENEMENT WHERE idEtudiant = :id AND dateHeureDebutEvent >= CURDATE() ORDER BY dateHeureDebutEvent ASC");
        $stmt->execute([':id' => $uid]);
        $all_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($all_events as $ev) {
            $events_js[] = [
                'date' => date('Y-m-d', strtotime($ev['dateHeureDebutEvent'])),
                'title' => $ev['titreEvent'],
                'type'  => strtolower($ev['typeEvent']),
            ];
        }
        // Dédoublonner
        $events_js = array_unique($events_js, SORT_REGULAR);
    }
} catch (Exception $e) {}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Étudiant — Accueil</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/Application/Public/css/accueil.css">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
</head>
<body>
    <div class="app">
        <!-- SIDEBAR CENTRALISÉE -->
        <aside class="sidebar">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>

        <!-- ----------------------------------------------------------------MAIN------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ -->
        <main class="main">
            <div class="topbar">
                <div class="search-box">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" placeholder="Rechercher (événements, tâches...)">
                </div>
                <div class="topbar-right">
                    <a href="index.php?c=notifications&a=index" class="icon-btn" aria-label="Notifications">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                        <span class="badge">5</span>
                    </a>
                    <div class="user-chip">
                        <div class="avatar">
                            <?php 
                                $user_name = isset($_SESSION["user_name"]) ? $_SESSION["user_name"] : "Étudiant";
                                $initiales = strtoupper(substr($user_name, 0, 2));
                                echo htmlspecialchars($initiales);
                            ?>
                        </div>
                        <span><?php echo htmlspecialchars($user_name); ?></span>
                        <span class="chevron">▾</span>
                    </div>
                </div>
            </div>

            <section class="greeting">
                <h2>Bonjour</h2>
                <p>Voici ce qui se passe aujourd'hui.</p>
            </section>

            <!-- STAT CARDS -->
            <section class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon icon-purple"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg></div>
                    <div class="stat-info">
                        <span class="stat-label">Événements</span>
                        <span class="stat-value"><?= sprintf('%02d', $nb_evenements_mois) ?> <small>ce mois</small></span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg></div>
                    <div class="stat-info">
                        <span class="stat-label">Tâches terminées</span>
                        <span class="stat-value"><?= sprintf('%02d', $nb_taches_terminees) ?> <small>ce mois</small></span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-orange"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></div>
                    <div class="stat-info">
                        <span class="stat-label">Tâches en cours</span>
                        <span class="stat-value"><?= sprintf('%02d', $nb_taches_en_cours) ?> <small>ce mois</small></span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-red"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 2H7v4h10V2zM7 22h10v-4H7v4zM5 6h14v12H5V6z"></path></svg></div>
                    <div class="stat-info">
                        <span class="stat-label">Tâches en retard</span>
                        <span class="stat-value"><?= sprintf('%02d', $nb_taches_en_retard) ?> <small>ce mois</small></span>
                    </div>
                </div>
            </section>

            <!-- CALENDAR + UPCOMING EVENTS -->
            <section class="content-row">
                <div class="card calendar-card">
                    <div class="calendar-header">
                        <button class="cal-nav" id="prevMonth"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg></button>
                        <span class="cal-title" id="calTitle"><?php 
                            $mois_fr = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];
                            echo $mois_fr[date('n') - 1] . ' ' . date('Y');
                        ?></span>
                        <button class="cal-nav" id="nextMonth"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
                        <div class="view-switch">
                            <button class="view-btn active">Mois</button>
                        </div>
                    </div>
                    <div class="calendar-grid" id="calendarGrid"></div>
                </div>

                <div class="card upcoming-card">
                    <div class="card-header">
                        <h3>Événements à venir</h3>
                        <!-- <a href="index.php?c=evenement&a=index" class="link-voir-tout">Voir tout</a> -->
                    </div>

                    <div class="upcoming-list">
                        <?php if (empty($evenements_a_venir)): ?>
                            <div class="upcoming-item">
                                <span class="up-title">Aucun événement à venir.</span>
                            </div>
                        <?php else: ?>
                            <?php foreach ($evenements_a_venir as $ev): ?>
                                <?php
                                    $typeClass = "icon-blue";
                                    $tagClass = "tag-blue";
                                    if ($ev['typeEvent'] === "Examen") { $typeClass = "icon-purple"; $tagClass = "tag-purple"; }
                                    if ($ev['typeEvent'] === "Projet") { $typeClass = "icon-green"; $tagClass = "tag-green"; }
                                    if ($ev['typeEvent'] === "Rendez-vous") { $typeClass = "icon-orange"; $tagClass = "tag-orange"; }
                                ?>
                                <div class="upcoming-item">
                                    <div class="up-icon <?= $typeClass ?>"><i class="material-icons">event</i></div>
                                    <div class="up-info">
                                        <span class="up-title"><?= htmlspecialchars($ev['titreEvent']) ?></span>
                                        <span class="up-date"><?= date('d M Y - H:i', strtotime($ev['dateHeureDebutEvent'])) ?></span>
                                    </div>
                                    <span class="up-tag <?= $tagClass ?>"><?= htmlspecialchars($ev['typeEvent']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- TASKS + STATS -->
            <section class="content-row bottom-row">
                <div class="card tasks-card">
                    <div class="card-header">
                        <h3>Mes tâches</h3>
                        <!-- <a href="index.php?c=taches&a=index" class="link-voir-tout">Voir tout</a> -->
                    </div>
                    <div class="task-list">
                        <?php if (empty($taches_recentes)): ?>
                            <div class="task-item">
                                <span class="task-name">Aucune tâche en cours.</span>
                            </div>
                        <?php else: ?>
                            <?php foreach ($taches_recentes as $t): ?>
                                <?php
                                    $prioClass = "priority-moyenne";
                                    if ($t['priorite_tache'] === "Élevée") $prioClass = "priority-eleve";
                                    if ($t['priorite_tache'] === "Faible") $prioClass = "priority-faible";
                                ?>
                                <label class="task-item">
                                    <input type="checkbox" onclick="location.href='/Application/index.php?page=taches&a=toggle&id=<?= $t['id_tache'] ?>&status=1'">
                                    <span class="task-name"><?= htmlspecialchars($t['nom_tache']) ?></span>
                                    <span class="task-priority <?= $prioClass ?>"><?= htmlspecialchars($t['priorite_tache']) ?></span>
                                    <span class="task-date"><?= date('d M', strtotime($t['deadline_tache'])) ?></span>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card chart-card">
                    <div class="card-header">
                        <h3>Statistiques</h3>
                        <!-- <span class="cette-semaine">Cette semaine ▾</span> -->
                    </div>
                    <div class="chart-body">
                        <div class="donut-wrap">
                            <canvas id="donutChart" width="160" height="160"></canvas>
                            <div class="donut-center">
                                <?php
                                    $total = $nb_taches_terminees + $nb_taches_en_cours + $nb_taches_en_retard;
                                    $prod = $total > 0 ? round(($nb_taches_terminees / $total) * 100) : 0;
                                ?>
                                <strong><?= $prod ?>%</strong>
                                <span>Productivité</span>
                            </div>
                        </div>
                        <ul class="legend">
                            <li><span class="dot dot-green"></span>Terminées <b><?= $nb_taches_terminees ?></b></li>
                            <li><span class="dot dot-orange"></span>En cours <b><?= $nb_taches_en_cours ?></b></li>
                            <li><span class="dot dot-red"></span>En retard <b><?= $nb_taches_en_retard ?></b></li>
                        </ul>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- --------------------------------------------------------------JS------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
    <script>
        const MOIS_FR = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];
        const JOURS_FR = ["Lun", "Mar", "Mer", "Jeu", "Ven", "Sam", "Dim"];
        let currentDate = new Date();

        // Récupération des événements dynamiques PHP vers JS
        const RAW_EVENTS = <?= json_encode($events_js) ?>;
        const EVENTS_BY_DAY = {};
        
        // Regrouper par jour (1 à 31) pour le mois actuel.
        // Note: Le calendrier affiche actuellement un mois spécifique, 
        // l'idéal est de filtrer par l'année et mois courant.
        RAW_EVENTS.forEach(ev => {
            const d = new Date(ev.date);
            const key = d.getFullYear() + "-" + d.getMonth() + "-" + d.getDate();
            if (!EVENTS_BY_DAY[key]) EVENTS_BY_DAY[key] = [];
            EVENTS_BY_DAY[key].push({ type: ev.type, label: ev.title });
        });

        const TODAY_HIGHLIGHT = new Date().getDate();

        function buildCalendar(date) {
            const grid = document.getElementById("calendarGrid");
            const title = document.getElementById("calTitle");
            grid.innerHTML = "";
            title.textContent = `${MOIS_FR[date.getMonth()]} ${date.getFullYear()}`;

            JOURS_FR.forEach(j => {
                const el = document.createElement("div");
                el.className = "cal-dow";
                el.textContent = j;
                grid.appendChild(el);
            });

            const year = date.getFullYear();
            const month = date.getMonth();
            const firstDay = new Date(year, month, 1);
            let startIndex = firstDay.getDay() - 1;
            if (startIndex < 0) startIndex = 6;
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const daysInPrevMonth = new Date(year, month, 0).getDate();
            const totalCells = Math.ceil((startIndex + daysInMonth) / 7) * 7;

            for (let i = 0; i < totalCells; i++) {
                const cell = document.createElement("div");
                cell.className = "cal-day";
                let dayNumber, isOutside = false;

                if (i < startIndex) {
                    dayNumber = daysInPrevMonth - (startIndex - i - 1);
                    isOutside = true;
                } else if (i >= startIndex + daysInMonth) {
                    dayNumber = i - (startIndex + daysInMonth) + 1;
                    isOutside = true;
                } else {
                    dayNumber = i - startIndex + 1;
                }

                if (isOutside) cell.classList.add("outside");
                const numEl = document.createElement("span");
                numEl.className = "day-num";
                numEl.textContent = dayNumber;

                if (!isOutside && dayNumber === TODAY_HIGHLIGHT) {
                    cell.classList.add("today");
                }

                cell.appendChild(numEl);

                if (!isOutside) {
                    const cellKey = year + "-" + month + "-" + dayNumber;
                    if (EVENTS_BY_DAY[cellKey]) {
                        EVENTS_BY_DAY[cellKey].forEach(evt => {
                            const evtEl = document.createElement("div");
                            evtEl.className = `cal-event evt-${evt.type}`;
                            evtEl.textContent = evt.label;
                            cell.appendChild(evtEl);
                        });
                    }
                }
                grid.appendChild(cell);
            }
        }

        function drawDonut() {
            const canvas = document.getElementById("donutChart");
            const ctx = canvas.getContext("2d");
            const data = [
                { value: <?= $nb_taches_terminees ?>, color: "#4CAF50" }, // Vert: terminées
                { value: <?= $nb_taches_en_cours ?>, color: "#FF9800" }, // Orange: en cours
                { value: <?= $nb_taches_en_retard ?>, color: "#F44336" }, // Rouge: en retard
            ];
            const total = data.reduce((s, d) => s + d.value, 0);
            const cx = canvas.width / 2;
            const cy = canvas.height / 2;
            const radius = 70;
            const lineWidth = 22;
            let startAngle = -Math.PI / 2;

            ctx.clearRect(0, 0, canvas.width, canvas.height);
            data.forEach(slice => {
                const sliceAngle = (slice.value / total) * Math.PI * 2;
                ctx.beginPath();
                ctx.arc(cx, cy, radius, startAngle, startAngle + sliceAngle);
                ctx.strokeStyle = slice.color;
                ctx.lineWidth = lineWidth;
                ctx.lineCap = "butt";
                ctx.stroke();
                startAngle += sliceAngle;
            });
        }

        document.getElementById("prevMonth").addEventListener("click", () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            buildCalendar(currentDate);
        });
        document.getElementById("nextMonth").addEventListener("click", () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            buildCalendar(currentDate);
        });
        document.querySelectorAll(".view-btn").forEach(btn => {
            btn.addEventListener("click", () => {
                document.querySelectorAll(".view-btn").forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
            });
        });
        document.querySelectorAll(".nav-item").forEach(item => {
            item.addEventListener("click", () => {
                document.querySelectorAll(".nav-item").forEach(i => i.classList.remove("active"));
                item.classList.add("active");
            });
        });
        document.querySelectorAll(".task-item input[type='checkbox']").forEach(box => {
            box.addEventListener("change", () => {
                const name = box.closest(".task-item").querySelector(".task-name");
                name.style.textDecoration = box.checked ? "line-through" : "none";
                name.style.color = box.checked ? "var(--text-soft)" : "var(--text-dark)";
            });
        });

        buildCalendar(currentDate);
        drawDonut();
    </script>
</body>
</html>