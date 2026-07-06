<?php
    /**
     * ROUTEUR PRINCIPAL : index.php
     * C'est le point d'entrée unique de notre application (Pattern "Front Controller").
     * Tous les clics et soumissions de formulaires passent par ici.
     * Le routeur lit le paramètre GET "page" (ex: ?page=accueil) et redirige l'exécution
     * vers le bon contrôleur et la bonne méthode.
     */

    // Configuration de PHP pour afficher toutes les erreurs (très utile en développement)
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Définition de constantes et fonctions de repli si elles n'existent pas sur le serveur (compatibilité)
    if (!defined('PASSWORD_DEFAULT')) {
        define('PASSWORD_DEFAULT', 1);
    }

    // Fonctions de hachage de mot de passe alternatives si la version PHP est ancienne
    if (!function_exists('password_hash')) {
        function password_hash($password, $algo, array $options = array()) {
            $salt = 'AgendaEtudiantFallbackSalt';
            $hash = hash('sha256', $salt . $password);
            return 'sha256$' . $hash;
        }
    }

    if (!function_exists('password_verify')) {
        function password_verify($password, $hash) {
            if (strpos($hash, 'sha256$') !== 0) {
                return false;
            }
            $stored = substr($hash, 7);
            $salt = 'AgendaEtudiantFallbackSalt';
            return hash('sha256', $salt . $password) === $stored;
        }
    }

    // Chargement des classes de configuration, des modèles et des contrôleurs nécessaires
    require_once("Config/Database.php");
    require_once("Models/EtudiantModel.php");
    require_once("Controllers/EvenementController.php");
    require_once("Controllers/TacheController.php");

    // Démarrage de la session PHP pour conserver l'état de connexion de l'étudiant
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Récupération de la page demandée. Si aucune page n'est fournie, on va à la "presentation"
    if(empty($_GET["page"])) {
        $page = "presentation";
    } else {
        $page = $_GET["page"];
    }

    // SÉCURITÉ : Restriction d'accès globale.
    // Si l'étudiant n'est pas connecté, il ne peut accéder qu'aux pages publiques.
    // Toute tentative d'accéder à une autre page le renvoie vers l'écran de connexion.
    $pages_publiques = ["presentation", "formulaire_connexion", "formulaire_inscription"];
    if (!in_array($page, $pages_publiques) && !isset($_SESSION["user_id"])) {
        header("Location: /Application/index.php?page=formulaire_connexion&a=index");
        exit;
    }

    // AIGUILLAGE (Routing) : On redirige vers le bon contrôleur en fonction de la page demandée
    switch($page) {
        case "presentation":
            $evenementController = new EvenementController();
            $evenementController->render("presentation", []);
            break;
        //===========================================inscription===============================================
        case "formulaire_inscription":
            $evenementController = new EvenementController();
            $action = isset($_GET["a"]) ? $_GET["a"] : "index";
            if ($action === "submit" && $_SERVER["REQUEST_METHOD"] === "POST") {
                $nom = trim(isset($_POST["nom"]) ? $_POST["nom"] : "");
                $email = trim(isset($_POST["email"]) ? $_POST["email"] : "");
                $telephone = trim(isset($_POST["telephone"]) ? $_POST["telephone"] : "");
                $universite = trim(isset($_POST["universite"]) ? $_POST["universite"] : "");
                $filiere = trim(isset($_POST["filiere"]) ? $_POST["filiere"] : "");
                $niveau = trim(isset($_POST["niveau"]) ? $_POST["niveau"] : "");
                $password = isset($_POST["password"]) ? $_POST["password"] : "";
                $confirm_password = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";
                $erreur = null;

                $_SESSION["old"] = [
                    "nom" => $nom,
                    "email" => $email,
                    "telephone" => $telephone,
                    "universite" => $universite,
                    "filiere" => $filiere,
                    "niveau" => $niveau,
                ];

                if ($nom === "" || $email === "" || $telephone === "" || $universite === "" || $filiere === "" || $niveau === "" || $password === "" || $confirm_password === "") {
                    $erreur = "Tous les champs sont obligatoires.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $erreur = "L'adresse email n'est pas valide.";
                } elseif (strlen($telephone) < 6 || !preg_match('/^[0-9 +().-]+$/', $telephone)) {
                    $erreur = "Le numéro de téléphone n'est pas valide.";
                } elseif (strlen($password) < 6) {
                    $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
                } elseif ($password !== $confirm_password) {
                    $erreur = "Les mots de passe ne correspondent pas.";
                } elseif (EtudiantModel::findByEmail($email) !== null) {
                    $erreur = "Cette adresse email est déjà utilisée.";
                }

                if ($erreur) {
                    $_SESSION["erreur"] = $erreur;
                    header('Location: /Application/index.php?page=formulaire_inscription&a=index');
                    exit;
                }

                $nomEtudiant = $nom;
                $prenomEtudiant = "";
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $created = EtudiantModel::create(
                    $nomEtudiant,
                    $prenomEtudiant,
                    $email,
                    $hashedPassword,
                    $telephone,
                    $universite,
                    $filiere,
                    $niveau
                );

                if (!$created) {
                    $db_err = isset($_SESSION['db_error']) ? " (Erreur SQL : " . $_SESSION['db_error'] . ")" : "";
                    $_SESSION["erreur"] = "Impossible de créer votre compte pour le moment. Réessayez plus tard." . $db_err;
                    unset($_SESSION['db_error']);
                    header('Location: /Application/index.php?page=formulaire_inscription&a=index');
                    exit;
                }

                unset($_SESSION["old"]);
                $_SESSION["success"] = "Votre compte a bien été créé. Vous pouvez maintenant vous connecter.";
                header('Location: /Application/index.php?page=formulaire_connexion&a=index');
                exit;
            }

            $evenementController->render("formulaire_inscription", []);
            break;
        //===========================================connexion===============================================
        case "formulaire_connexion":
            $evenementController = new EvenementController();
            $action = isset($_GET["a"]) ? $_GET["a"] : "index";
            if ($action === "submit" && $_SERVER["REQUEST_METHOD"] === "POST") {
                $email = trim(isset($_POST["email"]) ? $_POST["email"] : "");
                $password = isset($_POST["password"]) ? $_POST["password"] : "";
                $erreur = null;
                $_SESSION["old"] = ["email" => $email];

                if ($email === "" || $password === "") {
                    $erreur = "Veuillez indiquer votre adresse email et votre mot de passe.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $erreur = "L'adresse email n'est pas valide.";
                }

                $user = null;
                if (!$erreur) {
                    $user = EtudiantModel::findByEmail($email);
                    if (!$user || !password_verify($password, $user["motDePasse"])) {
                        $erreur = "Email ou mot de passe incorrect.";
                    }
                }

                if ($erreur) {
                    $_SESSION["erreur"] = $erreur;
                    header('Location: /Application/index.php?page=formulaire_connexion&a=index');
                    exit;
                }

                unset($_SESSION["old"]);
                $_SESSION["user_id"] = $user["idEtudiant"];
                $_SESSION["user_name"] = $user["nomEtudiant"];
                header('Location: /Application/index.php?page=accueil&a=index');
                exit;
            }
            $evenementController->render("formulaire_connexion", []);
            break;

        //===========================================sidebar===============================================
        case "accueil":
            $evenementController = new EvenementController();
            $evenementController->render("accueil", []);
            break;
        case "calendrier":
            $evenementController = new EvenementController();
            $evenementController->render("calendrier", []);
            break;
        case "taches":
            $tacheController = new TacheController();
            $action = isset($_GET["a"]) ? $_GET["a"] : "index";
            
            if ($action === "store" && $_SERVER["REQUEST_METHOD"] === "POST") {
                $nom_tache = trim(isset($_POST["nom_tache"]) ? $_POST["nom_tache"] : "");
                $type_tache = trim(isset($_POST["type_tache"]) ? $_POST["type_tache"] : "");
                $priorite_tache = trim(isset($_POST["priorite_tache"]) ? $_POST["priorite_tache"] : "");
                $deadline_tache = trim(isset($_POST["deadline_tache"]) ? $_POST["deadline_tache"] : "");

                if ($nom_tache !== "" && $type_tache !== "" && $priorite_tache !== "" && $deadline_tache !== "") {
                    $tacheController->createTache($nom_tache, $type_tache, $priorite_tache, $deadline_tache);
                    $_SESSION['toast'] = "Tâche ajoutée avec succès !";
                }
                header("Location: /Application/index.php?page=taches&a=index");
                exit;
            }

            if ($action === "update" && $_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET["id"])) {
                $id_tache = $_GET["id"];
                $nom_tache = trim(isset($_POST["nom_tache"]) ? $_POST["nom_tache"] : "");
                $type_tache = trim(isset($_POST["type_tache"]) ? $_POST["type_tache"] : "");
                $priorite_tache = trim(isset($_POST["priorite_tache"]) ? $_POST["priorite_tache"] : "");
                $deadline_tache = trim(isset($_POST["deadline_tache"]) ? $_POST["deadline_tache"] : "");
                $tache_est_terminer = isset($_POST["tache_est_terminer"]) ? (bool)$_POST["tache_est_terminer"] : false;

                if ($nom_tache !== "" && $type_tache !== "" && $priorite_tache !== "" && $deadline_tache !== "") {
                    $tacheController->modifyTache($id_tache, $nom_tache, $type_tache, $priorite_tache, $deadline_tache, $tache_est_terminer);
                    $_SESSION['toast'] = "Tâche modifiée avec succès !";
                }
                header("Location: /Application/index.php?page=taches&a=index");
                exit;
            }

            if ($action === "toggle" && isset($_GET["id"]) && isset($_GET["status"])) {
                $id_tache = $_GET["id"];
                $status = ((int)$_GET["status"]) === 1;
                $tacheController->toggleTacheStatus($id_tache, $status);
                header("Location: /Application/index.php?page=taches&a=index");
                exit;
            }

            if ($action === "toggle_ajax" && isset($_GET["id"]) && isset($_GET["status"])) {
                $id_tache = $_GET["id"];
                $status = ((int)$_GET["status"]) === 1;
                $success = $tacheController->toggleTacheStatus($id_tache, $status);
                header('Content-Type: application/json');
                echo json_encode(['status' => $success ? 'success' : 'error']);
                exit;
            }

            if ($action === "supprimer" && isset($_GET["id"])) {
                $id_tache = $_GET["id"];
                $tacheController->deleteTache($id_tache);
                $_SESSION['toast'] = "Tâche supprimée.";
                header("Location: /Application/index.php?page=taches&a=index");
                exit;
            }

            $tacheController->render("taches", []);
            break;
        case "evenements":
            $evenementController = new EvenementController();
            $action = isset($_GET["a"]) ? $_GET["a"] : "index";
            if ($action === "store" && $_SERVER["REQUEST_METHOD"] === "POST") {
                $titre_evt = trim(isset($_POST["titre_evt"]) ? $_POST["titre_evt"] : "");
                $date_evt = trim(isset($_POST["date_evt"]) ? $_POST["date_evt"] : "");
                $heure_debut_evt = trim(isset($_POST["heure_debut_evt"]) ? $_POST["heure_debut_evt"] : "");
                $heure_fin_evt = trim(isset($_POST["heure_fin_evt"]) ? $_POST["heure_fin_evt"] : "");
                $lieu_evt = trim(isset($_POST["lieu_evt"]) ? $_POST["lieu_evt"] : "");
                $categorie_evt = trim(isset($_POST["categorie_evt"]) ? $_POST["categorie_evt"] : "");

                if ($titre_evt !== "" && $date_evt !== "" && $heure_debut_evt !== "" && $heure_fin_evt !== "" && $lieu_evt !== "" && $categorie_evt !== "") {
                    $evenementController->createEvenement($titre_evt, $date_evt, $lieu_evt, $heure_debut_evt, $heure_fin_evt, $categorie_evt);
                    $_SESSION['toast'] = "Événement ajouté avec succès !";
                }
                header("Location: /Application/index.php?page=evenements&a=index");
                exit;
            }
            if ($action === "update" && $_SERVER["REQUEST_METHOD"] === "POST" && isset($_GET["id"])) {
                $id_evenement = $_GET["id"];
                $titre_evt = trim(isset($_POST["titre_evt"]) ? $_POST["titre_evt"] : "");
                $date_evt = trim(isset($_POST["date_evt"]) ? $_POST["date_evt"] : "");
                $heure_debut_evt = trim(isset($_POST["heure_debut_evt"]) ? $_POST["heure_debut_evt"] : "");
                $heure_fin_evt = trim(isset($_POST["heure_fin_evt"]) ? $_POST["heure_fin_evt"] : "");
                $lieu_evt = trim(isset($_POST["lieu_evt"]) ? $_POST["lieu_evt"] : "");
                $categorie_evt = trim(isset($_POST["categorie_evt"]) ? $_POST["categorie_evt"] : "");

                if ($titre_evt !== "" && $date_evt !== "") {
                    $evenementController->modifyEvenement($id_evenement, $titre_evt, $date_evt, $lieu_evt, $heure_debut_evt, $heure_fin_evt, $categorie_evt);
                    $_SESSION['toast'] = "Événement modifié avec succès !";
                }
                header("Location: /Application/index.php?page=evenements&a=index");
                exit;
            }
            if($action === "supprimer" && isset($_GET["id"])) {
                // Keep the raw id (e.g. EVT-00001) — do not cast to int
                $id_evenement = $_GET["id"];
                $evenementController->deleteEvenement($id_evenement);
                $_SESSION['toast'] = "Événement supprimé.";
                header("Location: /Application/index.php?page=evenements&a=index");
                exit;
            }
            $evenementController->render("evenements", []);
            break;
        case "notifications":
            $evenementController = new EvenementController();
            $evenementController->render("notifications", []);
            break;
        case "statistiques":
            $evenementController = new EvenementController();
            $evenementController->render("statistiques", []);
            break;
        case "profil":
            $evenementController = new EvenementController();
            $evenementController->render("profil", []);
            break;

        case "parametre":
            $evenementController = new EvenementController();
            $evenementController->render("parametre", []);
            break;
        case "deconnexion":
            $evenementController = new EvenementController();
            $evenementController->render("deconnexion", []);
            break;
        
        //===========================================evenements===============================================
        case "formulaire_modification_evenement":
            $evenementController = new EvenementController();
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            $event = null;
            if ($id) {
                $event = $evenementController->recupererEvenement($id);
            }
            $evenementController->render("formulaire_modification_evenement", [
                'event' => $event,
            ]);
            break;
        case "formulaire_ajout_evenement":
            $evenementController = new EvenementController();
            $evenementController->render("formulaire_ajout_evenement", []);
            break;

        //===========================================taches===============================================
        case "formulaire_ajout_tache":
            $tacheController = new TacheController();
            $tacheController->render("formulaire_ajout_tache", []);
            break;
        case "formulaire_modification_tache":
            $tacheController = new TacheController();
            $id = isset($_GET['id']) ? $_GET['id'] : null;
            $tache = null;
            if ($id) {
                $tache = $tacheController->recupererTache($id);
            }
            $tacheController->render("formulaire_modification_tache", [
                'tache' => $tache
            ]);
            break;
        //===========================================profil===============================================
        case "formulaire_modification_profil":
            $evenementController = new EvenementController();

            if (!isset($_SESSION['user_id'])) {
                header("Location: /Application/index.php?page=formulaire_connexion&a=index");
                exit;
            }

            $action = isset($_GET["a"]) ? $_GET["a"] : "index";
            $erreur = null;
            $user = null;
            $photo = 'default.png';

            if ($action === "submit" && $_SERVER["REQUEST_METHOD"] === "POST") {
                $nom = trim(isset($_POST["nom"]) ? $_POST["nom"] : "");
                $email = trim(isset($_POST["email"]) ? $_POST["email"] : "");
                $telephone = trim(isset($_POST["telephone"]) ? $_POST["telephone"] : "");
                $universite = trim(isset($_POST["universite"]) ? $_POST["universite"] : "");
                $filiere = trim(isset($_POST["filiere"]) ? $_POST["filiere"] : "");
                $niveau = strtoupper(trim(isset($_POST["niveau"]) ? $_POST["niveau"] : ""));

                // Identifier le champ vide pour un message précis
                if ($nom === "") {
                    $erreur = "Le champ Nom complet est obligatoire.";
                } elseif ($email === "") {
                    $erreur = "Le champ Email est obligatoire.";
                } elseif ($telephone === "") {
                    $erreur = "Le champ Téléphone est obligatoire.";
                } elseif ($universite === "") {
                    $erreur = "Le champ Université est obligatoire.";
                } elseif ($filiere === "") {
                    $erreur = "Le champ Filière est obligatoire.";
                } elseif ($niveau === "") {
                    $erreur = "Veuillez sélectionner votre Niveau.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $erreur = "L'adresse email n'est pas valide.";
                } elseif (strlen($telephone) < 6 || !preg_match('/^[0-9 +().-]+$/', $telephone)) {
                    $erreur = "Le numéro de téléphone n'est pas valide.";
                } else {
                    $existing = EtudiantModel::findByEmail($email);
                    if ($existing && $existing["idEtudiant"] != $_SESSION["user_id"]) {
                        $erreur = "Cette adresse email est déjà utilisée.";
                    }
                }

                // Traitement de l'upload de la photo de profil
                $photo_filename = null;
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['photo']['tmp_name'];
                    $fileName = $_FILES['photo']['name'];
                    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                    $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg');
                    if (in_array($fileExtension, $allowedfileExtensions)) {
                        // Nom de fichier unique pour éviter les collisions
                        $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                        $uploadFileDir = __DIR__ . '/uploads/';
                        
                        // S'assurer que le dossier "uploads" existe
                        if (!is_dir($uploadFileDir)) {
                            mkdir($uploadFileDir, 0755, true);
                        }
                        
                        $dest_path = $uploadFileDir . $newFileName;
                        if(move_uploaded_file($fileTmpPath, $dest_path)) {
                            $photo_filename = $newFileName;
                        } else {
                            $erreur = "Erreur lors de l'enregistrement de l'image de profil.";
                        }
                    } else {
                        $erreur = "Format d'image non valide (Extensions autorisées : JPG, JPEG, PNG, GIF).";
                    }
                }

                if (!$erreur) {
                    $updated = EtudiantModel::update(
                        $_SESSION["user_id"],
                        $nom,
                        "",
                        $email,
                        $telephone,
                        $universite,
                        $filiere,
                        $niveau,
                        $photo_filename
                    );

                    if ($updated) {
                        $_SESSION["user_name"] = $nom;
                        $_SESSION["succes"] = "Votre profil a été mis à jour.";
                        header("Location: /Application/index.php?page=profil&a=index");
                        exit;
                    }
                    $erreur = "Impossible de mettre à jour votre profil. Réessayez plus tard.";
                }

                // Preserve submitted values so user can see their input after validation failure.
                // Fetch existing user to get the current photo
                try {
                    $bdd = Database::getConnexion();
                    $stmt = $bdd->prepare("SELECT * FROM ETUDIANT WHERE idEtudiant = :id LIMIT 1");
                    $stmt->bindValue(':id', $_SESSION['user_id'], PDO::PARAM_STR);
                    $stmt->execute();
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $user = [];
                }
                
                // Override with submitted values
                if ($user) {
                    $user['nomEtudiant'] = $nom;
                    $user['emailEtudiant'] = $email;
                    $user['telephone'] = $telephone;
                    $user['universite'] = $universite;
                    $user['filiere'] = $filiere;
                    $user['niveau'] = strtoupper($niveau); // Ensure uppercase for select matching
                } else {
                    $user = [
                        'nomEtudiant' => $nom,
                        'emailEtudiant' => $email,
                        'telephone' => $telephone,
                        'universite' => $universite,
                        'filiere' => $filiere,
                        'niveau' => strtoupper($niveau),
                    ];
                }
            } else {
                try {
                    $bdd = Database::getConnexion();
                    $stmt = $bdd->prepare("SELECT * FROM ETUDIANT WHERE idEtudiant = :id LIMIT 1");
                    $stmt->bindValue(':id', $_SESSION['user_id'], PDO::PARAM_STR);
                    $stmt->execute();
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($user && isset($user['niveau'])) {
                        $user['niveau'] = strtoupper($user['niveau']);
                    }
                } catch (Exception $e) {
                    $user = false;
                }
            }

            if (!$user) {
                session_destroy();
                header("Location: /Application/index.php?page=formulaire_connexion&a=index");
                exit;
            }

            $photo = !empty($user['photo']) ? $user['photo'] : 'default.png';
            $evenementController->render("formulaire_modification_profil", [
                'user' => $user,
                'erreur' => $erreur,
                'photo' => $photo,
            ]);
            break;
        //===========================================profil===============================================
        default:
            $evenementController = new EvenementController();
            $evenementController->render("accueil", []);
            break;
            
        
    }
?>