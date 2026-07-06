<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Agenda Étudiant</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
    <link rel="stylesheet" href="/Application/Public/css/notifications.css">
</head>
<body>
<div class="app">
    <!-- --------------------------------------------------------------SIDEBAR------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->    <!-- SIDEBAR CENTRALISÉE -->
    <aside class="sidebar">
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    </aside>

    <!-- Main Content -->
    <main class="main">
        <div class="page-header">
            <h1 class="page-title">Notifications</h1>
            <button class="mark-all-btn">
                <i class="material-icons">check_circle</i>
                Marquer tout comme lu
            </button>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active">Toutes</button>
            <button class="tab">Non lues</button>
            <button class="tab">Rappels</button>
        </div>

        <!-- Notifications List -->
        <div class="notifications-container">
            <?php
            require_once __DIR__ . '/../Config/Database.php';
            if (session_status() === PHP_SESSION_NONE) session_start();
            $uid = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            $notifs = [];
            
            if ($uid) {
                try {
                    $bdd = Database::getConnexion();
                    // On simule des notifications en prenant les prochains événements
                    $stmt = $bdd->prepare("SELECT titreEvent, typeEvent, dateHeureDebutEvent FROM EVENEMENT WHERE idEtudiant = :id AND dateHeureDebutEvent >= NOW() ORDER BY dateHeureDebutEvent ASC LIMIT 5");
                    $stmt->execute([':id' => $uid]);
                    $evts = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($evts as $ev) {
                        $icon = 'event';
                        if ($ev['typeEvent'] == 'Examen') $icon = 'assignment_late';
                        else if ($ev['typeEvent'] == 'Cours') $icon = 'school';
                        else if ($ev['typeEvent'] == 'Rendez-vous') $icon = 'people';
                        $notifs[] = [
                            'titre' => 'Rappel: ' . $ev['titreEvent'],
                            'temps' => date('d M Y à H:i', strtotime($ev['dateHeureDebutEvent'])),
                            'badge' => 'À venir',
                            'icon'  => $icon
                        ];
                    }
                } catch (Exception $e) {}
            }
            ?>

            <?php if (empty($notifs)): ?>
                <div style="padding:20px; color:#666;">Aucune nouvelle notification.</div>
            <?php else: ?>
                <?php foreach ($notifs as $n): ?>
                <div class="notification-item unread">
                    <div class="notification-icon" style="background-color: var(--primary-light); color: var(--primary);">
                        <i class="material-icons"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title"><?= htmlspecialchars($n['titre']) ?></div>
                        <div class="notification-time"><?= $n['temps'] ?></div>
                    </div>
                    <span class="notification-badge"><?= $n['badge'] ?></span>
                    <i class="material-icons notification-arrow">chevron_right</i>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

    <script>
        // Tabs functionality
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Mark all as read
        document.querySelector('.mark-all-btn').addEventListener('click', function() {
            document.querySelectorAll('.notification-item').forEach(item => {
                item.classList.remove('unread');
            });
        });

        // Notification click
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function() {
                this.classList.remove('unread');
            });
        });
    </script>
</body>
</html>