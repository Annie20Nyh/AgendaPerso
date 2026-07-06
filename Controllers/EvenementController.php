<?php
require_once(__DIR__ . "/../Models/EvenementModel.php");

/**
 * CLASSE EVENEMENTCONTROLLER : Le Contrôleur pour la gestion des Événements.
 * Fait l'intermédiaire entre les actions de l'utilisateur (Calendrier, Accueil)
 * et le modèle d'événements (EvenementModel).
 */
class EvenementController {
    private $evenement_model;

    /**
     * Rendu des vues liées aux événements (Accueil, Calendrier, Événements, etc.)
     */
    public function render($vue, $donnees) {
        if (is_array($donnees)) {
            extract($donnees);
        }
        
        // Injection automatique de tous les événements si on demande la vue Calendrier ou Événements
        if (($vue === 'evenements' || $vue === 'calendrier') && !isset($evenements)) {
            $evenements = $this->listEvenements();
        }
        
        $corps = __DIR__ . "/../Views/" . $vue . ".php";
        require_once($corps);
    }

    /**
     * Action : Créer un nouvel événement.
     */
    public function createEvenement($titre_evt, $date_evt, $lieu_evt, $heure_debut_evt, $heure_fin_evt, $categorie_evt) {
        $this->evenement_model = new EvenementModel();
        $success = false;
        
        // Validation basique côté serveur
        if (strlen($titre_evt) >= 1 && !empty($date_evt) && !empty($heure_debut_evt) && !empty($heure_fin_evt)) {
            // Remplissage des propriétés du modèle
            $this->evenement_model->set_titre_evt($titre_evt);
            $this->evenement_model->set_date_evt($date_evt);
            $this->evenement_model->set_lieu_evt($lieu_evt);
            $this->evenement_model->set_heure_debut_evt($heure_debut_evt);
            $this->evenement_model->set_heure_fin_evt($heure_fin_evt);
            $this->evenement_model->set_categorie_evt($categorie_evt);
            
            // Récupération de l'identifiant de la session (étudiant connecté)
            if (session_status() === PHP_SESSION_NONE) session_start();
            $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            $this->evenement_model->set_idEtudiant($userId);
            
            $success = $this->evenement_model->create();
        }
        return $success;
    }

    /**
     * Action : Modifier un événement existant.
     */
    public function modifyEvenement($id_evenement, $titre_evt, $date_evt, $lieu_evt, $heure_debut_evt, $heure_fin_evt, $categorie_evt) {
        $this->evenement_model = new EvenementModel();
        $success = false;
        
        if (strlen(trim($titre_evt)) >= 1 && !empty($date_evt) && !empty($heure_debut_evt) && !empty($heure_fin_evt) && trim($lieu_evt) !== '' && trim($categorie_evt) !== '') {
            $this->evenement_model->set_titre_evt($titre_evt);
            $this->evenement_model->set_date_evt($date_evt);
            $this->evenement_model->set_lieu_evt($lieu_evt);
            $this->evenement_model->set_heure_debut_evt($heure_debut_evt);
            $this->evenement_model->set_heure_fin_evt($heure_fin_evt);
            $this->evenement_model->set_categorie_evt($categorie_evt);
            $this->evenement_model->set_id_evenement($id_evenement);
            
            $success = $this->evenement_model->update();
        }
        return $success;
    }

    /**
     * Action : Supprimer un événement.
     */
    public function deleteEvenement($id_evenement) {
        $this->evenement_model = new EvenementModel();
        $success = false;
        if (!empty($id_evenement)) {
            $this->evenement_model->set_id_evenement($id_evenement);
            $success = $this->evenement_model->delete();
        }
        return $success;
    }

    // Liste tous les événements de l'étudiant connecté ao am base donner.//
    public function listEvenements() {
        $this->evenement_model = new EvenementModel();
        return $this->evenement_model->read_all();
    }

    
    //  Liste les événements triés par ordre chronologique de date.
     
    public function listEvenementsParDate() {
        $this->evenement_model = new EvenementModel();
        return $this->evenement_model->read_all_by_date();
    }

    /**
     * Récupère un événement spécifique via son ID (pour le formulaire de modification).
     */
    public function recupererEvenement($id_evenement) {
        $this->evenement_model = new EvenementModel();
        $this->evenement_model->set_id_evenement($id_evenement);
        return $this->evenement_model->read_one();
    }

    /**
     * Recherche d'événements par titre (pour la barre de recherche).
     */
    public function listEvenementsParTitreEvt($titre_evt) {
        $this->evenement_model = new EvenementModel();
        // Utilisation de jokers '%' pour la clause SQL LIKE (ex: %Examen%)
        $this->evenement_model->set_titre_evt("%".$titre_evt."%");
        return $this->evenement_model->read_by_title_evt();
    } 

// recherche par motcle
//     public function rechercher() {
//     $motcle = $_GET['motcle'] ?? "";
//     $resultats = $this->modele->rechercher($motcle);
//     require "Views/ListeVehicules.php";
// }
}
?>

    