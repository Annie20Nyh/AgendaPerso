<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier - Agenda Étudiant</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/Application/Public/css/calendrier.css">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
</head>

<body>
    <div class="app">
        <!-- SIDEBAR CENTRALISÉE -->
        <aside class="sidebar">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>

        <!-- Main Content -->
        <main class="main">
            <div class="page-header">
                <h1 class="page-title">Calendrier</h1>
                <div class="calendar-controls">
                    <div class="nav-month">
                        <button id="prev-month"><i class="material-icons">chevron_left</i></button>
                        <h2 id="current-month-year">Juin 2026</h2>
                        <button id="next-month"><i class="material-icons">chevron_right</i></button>
                    </div>
                    <div>
                        <button class="today-btn">Aujourd'hui</button>
                        <button class="view-btn active">Mois</button>
                    </div>
                    <button class="btn-add">
                        <i class="material-icons">add</i>
                        Ajouter
                    </button>
                </div>
            </div>

            <div class="calendar-container">
                <div class="calendar-weekdays">
                    <div class="weekday">Lun</div>
                    <div class="weekday">Mar</div>
                    <div class="weekday">Mer</div>
                    <div class="weekday">Jeu</div>
                    <div class="weekday">Ven</div>
                    <div class="weekday">Sam</div>
                    <div class="weekday">Dim</div>
                </div>
                <div class="calendar-days" id="calendar-days">
                    <!-- Les jours seront générés par JavaScript -->
                </div>
                <div class="legend">
                    <div class="legend-item">
                        <span class="legend-color exam"></span>
                        <span>Examen</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color project"></span>
                        <span>Projet</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color meeting"></span>
                        <span>Rendez-vous</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color course"></span>
                        <span>Cours</span>
                    </div>
                </div>
            </div>
        </main>

    </div>

    <!-- --------------------------------------------------------------JS------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
    <script>
        // Données des événements de l'étudiant
        const events = [
<?php
if (isset($evenements)) {
    foreach ($evenements as $ev) {
        $type = 'other';
        if ($ev['categorie_evt'] === 'Examen') $type = 'exam';
        else if ($ev['categorie_evt'] === 'Projet') $type = 'project';
        else if ($ev['categorie_evt'] === 'Cours') $type = 'course';
        else if ($ev['categorie_evt'] === 'Rendez-vous') $type = 'meeting';
        echo "            { date: new Date('{$ev['date_evt']}'), title: '" . addslashes($ev['titre_evt']) . "', time: '{$ev['heure_debut_evt']}', type: '$type' },\n";
    }
}
?>
        ];

        // Démarrage automatique sur le mois et l'année en cours
        const todayDateObj = new Date();
        let currentMonth = todayDateObj.getMonth();
        let currentYear = todayDateObj.getFullYear();

        // Noms des mois
        const monthNames = [
            "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
            "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"
        ];

        // Générer le calendrier
        function generateCalendar(month, year) {
            const calendarDays = document.getElementById('calendar-days');
            calendarDays.innerHTML = '';

            // Mettre à jour le titre du mois
            document.getElementById('current-month-year').textContent = `${monthNames[month]} ${year}`;

            // Premier jour du mois
            const firstDay = new Date(year, month, 1).getDay();
            // Dernier jour du mois
            const lastDate = new Date(year, month + 1, 0).getDate();
            // Dernier jour du mois précédent
            const prevLastDate = new Date(year, month, 0).getDate();

            // Aujourd'hui
            const today = new Date();
            const isCurrentMonth = month === today.getMonth() && year === today.getFullYear();
            const todayDate = today.getDate();

            // Jours du mois précédent
            for (let i = firstDay - 1; i >= 0; i--) {
                const dayElement = document.createElement('div');
                dayElement.className = 'day empty other-month';
                dayElement.innerHTML = `<span class="day-number">${prevLastDate - i}</span>`;
                calendarDays.appendChild(dayElement);
            }

            // Jours du mois actuel
            for (let date = 1; date <= lastDate; date++) {
                const dayElement = document.createElement('div');
                dayElement.className = 'day';

                // Vérifier si c'est aujourd'hui
                if (isCurrentMonth && date === todayDate) {
                    dayElement.classList.add('today');
                }

                // Ajouter le numéro du jour
                dayElement.innerHTML = `<span class="day-number">${date}</span>`;

                // Ajouter les événements pour ce jour
                const dayEvents = events.filter(event =>
                    event.date.getDate() === date &&
                    event.date.getMonth() === month &&
                    event.date.getFullYear() === year
                );

                dayEvents.forEach(event => {
                    const eventElement = document.createElement('div');
                    eventElement.className = `event ${event.type}`;
                    eventElement.textContent = `${event.title} ${event.time}`;
                    dayElement.appendChild(eventElement);
                });

                calendarDays.appendChild(dayElement);
            }

            // Jours du mois suivant
            const totalDays = firstDay + lastDate;
            const remainingDays = 7 - (totalDays % 7);
            if (remainingDays < 7) {
                for (let i = 1; i <= remainingDays; i++) {
                    const dayElement = document.createElement('div');
                    dayElement.className = 'day empty other-month';
                    dayElement.innerHTML = `<span class="day-number">${i}</span>`;
                    calendarDays.appendChild(dayElement);
                }
            }
        }

        // Navigation mois
        document.getElementById('prev-month').addEventListener('click', () => {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            generateCalendar(currentMonth, currentYear);
        });

        document.getElementById('next-month').addEventListener('click', () => {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            generateCalendar(currentMonth, currentYear);
        });

        // Bouton Aujourd'hui
        document.querySelector('.today-btn').addEventListener('click', () => {
            const today = new Date();
            currentMonth = today.getMonth();
            currentYear = today.getFullYear();
            generateCalendar(currentMonth, currentYear);
        });

        // Bouton Ajouter
        document.querySelector('.btn-add').addEventListener('click', () => {
            location.href = '/Application/index.php?page=formulaire_ajout_evenement&a=index';
        });

        // Boutons de vue
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Générer le calendrier initial
        generateCalendar(currentMonth, currentYear);
    </script>
</body>

</html>