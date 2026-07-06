<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - Agenda Étudiant</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="/Application/Public/css/general.css">
    <link rel="stylesheet" href="/Application/Public/css/parametre.css">
</head>

<body>
    <div class="app">
    <!-- --------------------------------------------------------------SIDEBAR------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- -->
        <!-- SIDEBAR CENTRALISÉE -->
        <aside class="sidebar">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </aside>

    <!-- Main Content -->
    <main class="main">
        <div class="page-header">
            <h1 class="page-title">Paramètres</h1>
        </div>

        <div class="settings-container">
            <!-- Préférences générales -->
            <div class="settings-section">
                <h2 class="section-title">Préférences générales</h2>

                <div class="form-group">
                    <div class="form-row">
                        <label class="form-label">Langue</label>
                        <div class="select-container">
                            <select class="select-input">
                                <option value="fr" selected>Français</option>
                                <option value="en">English</option>
                                <option value="ar">العربية</option>
                            </select>
                            <i class="material-icons select-icon">arrow_drop_down</i>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-row">
                        <label class="form-label">Fuseau horaire</label>
                        <div class="select-container">
                            <select class="select-input">
                                <option value="UTC+1" selected>(UTC+01:00) Tunis</option>
                                <option value="UTC+0">(UTC+00:00) Londres</option>
                                <option value="UTC-5">(UTC-05:00) New York</option>
                            </select>
                            <i class="material-icons select-icon">arrow_drop_down</i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Apparence -->
            <div class="settings-section">
                <h2 class="section-title">Apparence</h2>

                <div class="form-group">
                    <div class="form-row">
                        <label class="form-label">Thème</label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="theme" class="radio-input" value="light" checked>
                                <span class="radio-label">Clair</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="theme" class="radio-input" value="dark">
                                <span class="radio-label">Sombre</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="theme" class="radio-input" value="system">
                                <span class="radio-label">Système</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <div class="settings-section">
                <h2 class="section-title">Notifications</h2>

                <div class="form-group">
                    <div class="toggle-group">
                        <label class="form-label">Notifications par email</label>
                        <label class="toggle-container">
                            <input type="checkbox" class="toggle-input" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <div class="toggle-group">
                        <label class="form-label">Notifications push</label>
                        <label class="toggle-container">
                            <input type="checkbox" class="toggle-input" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <div class="toggle-group">
                        <label class="form-label">Rappels d'événements</label>
                        <label class="toggle-container">
                            <input type="checkbox" class="toggle-input" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </main>
    </div>

    <script>
        // Theme radio buttons
        document.querySelectorAll('input[name="theme"]').forEach(radio => {
            radio.addEventListener('change', function () {
                // Apply theme logic here
                console.log('Theme changed to:', this.value);
            });
        });

        // Toggle switches
        document.querySelectorAll('.toggle-input').forEach(toggle => {
            toggle.addEventListener('change', function () {
                // Toggle notification settings here
                console.log('Toggle changed:', this.checked);
            });
        });

        // Select inputs
        document.querySelectorAll('.select-input').forEach(select => {
            select.addEventListener('change', function () {
                // Update settings here
                console.log('Select changed:', this.value);
            });
        });
    </script>
</body>

</html>