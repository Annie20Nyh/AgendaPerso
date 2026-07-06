<?php
require_once(__DIR__ . "/../Models/TacheModel.php");

/**
 * CLASSE TACHECONTROLLER : Le Contrôleur pour la gestion des Tâches.
 * Il fait le lien entre l'utilisateur (requêtes HTTP), le modèle (TacheModel)
 * et les vues (fichiers d'interface graphique PHP/HTML).
 */
class TacheController {
    private $tache_model;

    /**
     * Méthode pour faire le rendu d'une vue HTML en lui injectant des données.
     * @param string $vue Nom du fichier de la vue (sans l'extension .php)
     * @param array $donnees Tableau de données à injecter à la vue
     */
    public function render($vue, $donnees = []) {
        // La fonction extract() transforme les clés d'un tableau associatif en variables PHP utilisables dans la vue.
        // Exemple : ['taches' => $taches] devient la variable $taches.
        if (is_array($donnees)) {
            extract($donnees);
        }
        
        // Injection automatique de la liste des tâches si on appelle l'écran du Kanban (la vue "taches")
        if ($vue === 'taches' && !isset($taches)) {
            $taches = $this->listTaches();
        }
        
        // Chemin physique du fichier de vue
        $corps = __DIR__ . "/../Views/" . $vue . ".php";
        require_once($corps);
    }

    /**
     * Action : Création d'une nouvelle tâche.
     */
    public function createTache($nom_tache, $type_tache, $priorite_tache, $deadline_tache) {
        $this->tache_model = new TacheModel();
        $success = false;
        
        // Validation simple côté serveur des données saisies par l'étudiant
        if (strlen(trim($nom_tache)) >= 1 && !empty($type_tache) && !empty($priorite_tache) && !empty($deadline_tache)) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            // On récupère l'ID de l'étudiant actuellement connecté pour lui lier la tâche
            $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            
            // Passage des données au modèle via ses setters
            $this->tache_model->set_idEtudiant($userId);
            $this->tache_model->set_nom_tache($nom_tache);
            $this->tache_model->set_type_tache($type_tache);
            $this->tache_model->set_priorite_tache($priorite_tache);
            $this->tache_model->set_deadline_tache($deadline_tache);
            $this->tache_model->set_tache_est_terminer(false); // Toute nouvelle tâche est à faire (non terminée)
            
            // Demande d'insertion dans la base de données
            $success = $this->tache_model->create();
        }
        return $success;
    }

    /**
     * Action : Modification d'une tâche existante.
     */
    public function modifyTache($id_tache, $nom_tache, $type_tache, $priorite_tache, $deadline_tache, $tache_est_terminer) {
        $this->tache_model = new TacheModel();
        $success = false;
        
        if (!empty($id_tache) && strlen(trim($nom_tache)) >= 1 && !empty($type_tache) && !empty($priorite_tache) && !empty($deadline_tache)) {
            $this->tache_model->set_id_tache($id_tache);
            $this->tache_model->set_nom_tache($nom_tache);
            $this->tache_model->set_type_tache($type_tache);
            $this->tache_model->set_priorite_tache($priorite_tache);
            $this->tache_model->set_deadline_tache($deadline_tache);
            $this->tache_model->set_tache_est_terminer($tache_est_terminer);
            
            $success = $this->tache_model->update();
        }
        return $success;
    }

    /**
     * Action rapide : Cocher / décocher une tâche directement (sans formulaire complet).
     * @param string $id_tache
     * @param bool $tache_est_terminer
     */
    public function toggleTacheStatus($id_tache, $tache_est_terminer) {
        $this->tache_model = new TacheModel();
        if (!empty($id_tache)) {
            $this->tache_model->set_id_tache($id_tache);
            $this->tache_model->set_tache_est_terminer($tache_est_terminer);
            // Utilise une requête optimisée qui ne met à jour QUE le statut
            return $this->tache_model->updateStatusOnly();
        }
        return false;
    }

    /**
     * Action : Suppression d'une tâche.
     */
    public function deleteTache($id_tache) {
        $this->tache_model = new TacheModel();
        $success = false;
        if (!empty($id_tache)) {
            $this->tache_model->set_id_tache($id_tache);
            $success = $this->tache_model->delete();
        }
        return $success;
    }

    /**
     * Liste toutes les tâches appartenant à l'étudiant connecté.
     */
    public function listTaches() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        
        $this->tache_model = new TacheModel();
        $this->tache_model->set_idEtudiant($userId);
        return $this->tache_model->read_all();
    }

    /**
     * Récupère une tâche spécifique via son ID (par exemple pour l'afficher sur le formulaire de modification).
     */
    public function recupererTache($id_tache) {
        $this->tache_model = new TacheModel();
        $this->tache_model->set_id_tache($id_tache);
        return $this->tache_model->read_one();
    }
}
?>