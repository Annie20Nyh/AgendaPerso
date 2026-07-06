# Fiche Technique & Présentation : Agenda Étudiant

Ce document fait office de **fiche technique** et de **guide de présentation** pour le projet académique **Agenda Étudiant** (Licence 1). Il détaille l'architecture, la stack technique, la structure de la base de données et les choix ergonomiques du projet.

---

## 1. Présentation Générale

L'**Agenda Étudiant** est une application web conçue pour aider les étudiants à organiser leur vie académique et personnelle. Il centralise la gestion du temps, le suivi des devoirs/tâches et l'organisation des révisions à travers une interface intuitive, moderne et rapide.

### Objectifs du Projet
- Offrir un tableau de bord clair pour visualiser les priorités du jour.
- Rendre le suivi des devoirs ludique et simple grâce à un tableau Kanban interactif.
- Gérer les événements importants (cours, examens, rendus de projets).
- Mettre en œuvre une architecture propre et sécurisée conforme aux standards de niveau Licence.

---

## 2. Fonctionnalités Clés (Vue Utilisateur)

L'application est découpée en plusieurs modules cohérents, accessibles via un menu de navigation latéral fixe :

1. **Tableau de Bord (Accueil)**
   - Synthèse de la journée de l'étudiant.
   - Affichage dynamique des événements futurs (les événements passés sont automatiquement archivés et masqués pour garder l'interface propre).
   - Indicateurs statistiques de productivité (pourcentage de complétion des tâches).

2. **Calendrier Interactif**
   - Visualisation globale et claire des rendez-vous, cours et examens.
   - Code couleur distinct par type d'événement pour une lecture rapide.

3. **Gestionnaire de Tâches (Tableau Kanban)**
   - Tri des tâches par colonnes ("À faire" vs "Terminées").
   - **Interaction instantanée** : Cases à cocher permettant de basculer le statut d'une tâche d'un clic sans recharger la page (via des appels asynchrones JS/AJAX).
   - Niveaux de priorité ("Faible", "Moyenne", "Élevée") et dates limites de rendu (Deadlines).

4. **Notifications Centralisées**
   - Rappels générés automatiquement en fonction des événements à venir (Cours, Examens, Projets).
   - Possibilité de tout marquer comme lu en un clic.

5. **Profil Utilisateur**
   - Personnalisation des données académiques (Université, Filière, Niveau d'études).
   - Modification sécurisée des coordonnées (Email, Téléphone).

---

## 3. Fiche Technique (Stack & Architecture)

### Stack Technologique
- **Serveur & Logique** : PHP (version 7.4 à 8.x), pur (Vanilla PHP) pour respecter les contraintes académiques sans framework lourd.
- **Base de Données** : MariaDB / MySQL accessible via la bibliothèque PHP **PDO** (PHP Data Objects).
- **Interface (Frontend)** : HTML5 sémantique, CSS3 moderne (Flat Design avec palette Indigo `#4F46E5` unifiée, sans dégradés) et JavaScript natif pour le dynamisme (Kanban, AJAX, gestion des mots de passe visibles).

### Architecture logicielle : Le pattern MVC
L'application respecte rigoureusement le modèle d'architecture **MVC** (Modèle-Vue-Contrôleur) :

- **Le Routeur unique (`index.php`)** : Point d'entrée exclusif de l'application. Il filtre les requêtes, vérifie que l'utilisateur est authentifié (`$_SESSION`), et instancie le bon contrôleur.
- **Les Modèles (Dossier `Models/`)** : Seuls fichiers autorisés à interagir avec la base de données. Ils exécutent les requêtes préparées.
- **Les Contrôleurs (Dossier `Controllers/`)** : Reçoivent les variables postées, appliquent les règles de validation et sélectionnent la vue appropriée.
- **Les Vues (Dossier `Views/`)** : Uniquement du code HTML, CSS et des petits affichages dynamiques PHP (`echo`, `foreach`).

---

## 4. Modèle Conceptuel de Données (Base de Données)

Le schéma relationnel repose sur 3 entités principales liées entre elles pour garantir la cohérence des données :

- **Table ETUDIANT** : Contient les informations de connexion et le profil universitaire.
- **Table EVENEMENT** : Stocke les cours, les examens, etc., reliés à un étudiant.
- **Table TACHE** : Gère les devoirs et projets avec leur niveau de priorité et leur statut (à faire/terminé).

### Règles de Gestion de la Base de Données
- **Clés Étrangères (`FOREIGN KEY`)** : Les tables `EVENEMENT` et `TACHE` sont liées à la clé primaire de la table `ETUDIANT` via le champ `idEtudiant`.
- **Suppression en Cascade (`ON DELETE CASCADE`)** : Si un compte étudiant est supprimé, toutes ses tâches et tous ses événements sont automatiquement effacés de la base de données pour éviter d'encombrer le serveur avec des données orphelines.

---

## 5. Sécurité et Bonnes Pratiques

- **Protection contre les injections SQL** : Utilisation exclusive des requêtes préparées de PDO avec liaison des paramètres via `bindValue()` pour neutraliser les entrées frauduleuses.
- **Sécurité des Mots de Passe** : Hachage fort des mots de passe utilisateurs à l'inscription avec `password_hash()` et vérification par `password_verify()`. Une fonction de secours SHA-256 robuste est intégrée en cas d'incompatibilité de version de serveur.
- **Validation côté Serveur** : Toutes les données saisies par l'utilisateur sont filtrées et nettoyées (`trim()`, `filter_var()`) avant traitement.
- **Gestion des Sessions** : Utilisation des sessions sécurisées PHP pour empêcher l'accès aux pages privées sans authentification active.
