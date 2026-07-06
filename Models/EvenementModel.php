<?php
require_once(__DIR__ . "/../Config/Database.php");
class EvenementModel {
    private $id_evenement;
    private $idEtudiant;
    private $titre_evt;
    private $date_evt;
    private $lieu_evt;
    private $heure_debut_evt;
    private $heure_fin_evt;
    private $categorie_evt;

    //================================les getters==============================
    public function get_id_evenement() {
        return $this->id_evenement;
    }
    public function get_titre_evt() {
        return $this->titre_evt;
    }
    public function get_date_evt() {
        return $this->date_evt;
    }
    public function get_lieu_evt() {
        return $this->lieu_evt;
    }
    public function get_heure_debut_evt() {
        return $this->heure_debut_evt;
    }
    public function get_heure_fin_evt() {
        return $this->heure_fin_evt;
    }
    public function get_categorie_evt() {
        return $this->categorie_evt;
    }

    //================================les setters==============================
    public function set_id_evenement($id_evenement) {
        $this->id_evenement = $id_evenement;
    }
    public function set_titre_evt($titre_evt) {
        $this->titre_evt = $titre_evt;
    }
    public function set_date_evt($date_evt) {
        $this->date_evt = $date_evt;
    }
    public function set_lieu_evt($lieu_evt) {
        $this->lieu_evt = $lieu_evt;
    }
    public function set_heure_debut_evt($heure_debut_evt) {
        $this->heure_debut_evt = $heure_debut_evt;
    }
    public function set_heure_fin_evt($heure_fin_evt) {
        $this->heure_fin_evt = $heure_fin_evt;
    }
    public function set_categorie_evt($categorie_evt) {
        $this->categorie_evt = $categorie_evt;
    }

    public function set_idEtudiant($idEtudiant) {
        $this->idEtudiant = $idEtudiant;
    }



//rechecher par mot cles
//     public function rechercher($motcle) {
//     $sql = "SELECT * FROM vehicule
//             WHERE immatriculation LIKE ?
//                OR marque LIKE ?";
//     $stmt = $this->pdo->prepare($sql);
//     $recherche = "%".$motcle."%";
//     $stmt->execute([$recherche, $recherche]);
//     return $stmt->fetchAll(PDO::FETCH_ASSOC);
// }

    //================================les functions==============================
    public function create() {
        try {
            $bdd = Database::getConnexion();
            // generate id like EVT-00001
            $stmt = $bdd->prepare("SELECT idEvent FROM EVENEMENT ORDER BY idEvent DESC LIMIT 1");
            $stmt->execute();
            $last = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->closeCursor();
            if (!$last || !isset($last['idEvent'])) {
                $id = 'EVT-00001';
            } else {
                $number = intval(substr($last['idEvent'], 4));
                $id = sprintf('EVT-%05d', $number + 1);
            }

            $dateDebut = trim($this->date_evt . ' ' . $this->heure_debut_evt);
            $dateFin = trim($this->date_evt . ' ' . $this->heure_fin_evt);

            $req = "INSERT INTO EVENEMENT (idEvent, idEtudiant, titreEvent, typeEvent, dateHeureDebutEvent, dateHeureFinEvent, lieuEvent) ";
            $req .= "VALUES (:idEvent, :idEtudiant, :titreEvent, :typeEvent, :dateDebut, :dateFin, :lieu)";
            $etat = $bdd->prepare($req);
            $etat->bindParam(":idEvent", $id);
            $etat->bindParam(":idEtudiant", $this->idEtudiant);
            $etat->bindParam(":titreEvent", $this->titre_evt);
            $etat->bindParam(":typeEvent", $this->categorie_evt);
            $etat->bindParam(":dateDebut", $dateDebut);
            $etat->bindParam(":dateFin", $dateFin);
            $etat->bindParam(":lieu", $this->lieu_evt);
            $etat->execute();
            $etat->closeCursor();
            return true;
        } catch(Exception $e) {
            error_log('EvenementModel::create error: ' . $e->getMessage());
            return false;
        }
    }
    public function update() {
        try {
            $bdd = Database::getConnexion();
            // build datetimes
            $dateDebut = trim($this->date_evt . ' ' . $this->heure_debut_evt);
            $dateFin = trim($this->date_evt . ' ' . $this->heure_fin_evt);

            $req = "UPDATE EVENEMENT SET titreEvent = :titreEvent, typeEvent = :typeEvent, dateHeureDebutEvent = :dateDebut, dateHeureFinEvent = :dateFin, lieuEvent = :lieu WHERE idEvent = :idEvent";
            $etat = $bdd->prepare($req);
            $etat->bindParam(":idEvent", $this->id_evenement);
            $etat->bindParam(":titreEvent", $this->titre_evt);
            $etat->bindParam(":typeEvent", $this->categorie_evt);
            $etat->bindParam(":dateDebut", $dateDebut);
            $etat->bindParam(":dateFin", $dateFin);
            $etat->bindParam(":lieu", $this->lieu_evt);
            $etat->execute();
            $etat->closeCursor();
            return true;
        } catch(Exception $e) {
            error_log('EvenementModel::update error: ' . $e->getMessage());
            return false;
        }
    }
    public function delete() {
        try {
            $bdd = Database::getConnexion();
            $req = "DELETE FROM EVENEMENT WHERE idEvent = :idEvent";
            $etat = $bdd->prepare($req);
            $etat->bindParam(":idEvent", $this->id_evenement);
            $etat->execute();
            $etat->closeCursor();
            return true;
        } catch(Exception $e) {
            return false;
        }
    }

    //================================les listes de lecture==============================
    public function read_all() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $bdd = Database::getConnexion();
        $req = "SELECT * FROM EVENEMENT WHERE idEtudiant = :idEtudiant ORDER BY dateHeureDebutEvent ASC";
        $etat = $bdd->prepare($req);
        $etat->bindValue(':idEtudiant', $userId, PDO::PARAM_STR);
        $etat->execute();
        $rows = $etat->fetchAll(PDO::FETCH_ASSOC);
        $etat->closeCursor();
        $data = [];
        foreach($rows as $r) {
            $data[] = [
                'id_evenement' => isset($r['idEvent']) ? $r['idEvent'] : null,
                'titre_evt' => isset($r['titreEvent']) ? $r['titreEvent'] : '',
                'date_evt' => isset($r['dateHeureDebutEvent']) ? date('Y-m-d', strtotime($r['dateHeureDebutEvent'])) : '',
                'heure_debut_evt' => isset($r['dateHeureDebutEvent']) ? date('H:i', strtotime($r['dateHeureDebutEvent'])) : '',
                'heure_fin_evt' => isset($r['dateHeureFinEvent']) ? date('H:i', strtotime($r['dateHeureFinEvent'])) : '',
                'lieu_evt' => isset($r['lieuEvent']) ? $r['lieuEvent'] : '',
                'categorie_evt' => isset($r['typeEvent']) ? $r['typeEvent'] : '',
            ];
        }
        return $data;
    }

    public function read_one() {
        $bdd = Database::getConnexion();
        $req = "SELECT * FROM EVENEMENT WHERE idEvent = :id_evenement";
        $etat = $bdd->prepare($req);
        $etat->bindParam(":id_evenement", $this->id_evenement);
        $etat->execute();
        $rows = $etat->fetchAll(PDO::FETCH_ASSOC);
        $etat->closeCursor();
        if(count($rows) === 0) {
            return null;
        }
        $r = $rows[0];
        return [
            'id_evenement' => isset($r['idEvent']) ? $r['idEvent'] : (isset($r['id_evenement']) ? $r['id_evenement'] : null),
            'titre_evt' => isset($r['titreEvent']) ? $r['titreEvent'] : (isset($r['titre_evt']) ? $r['titre_evt'] : ''),
            'date_evt' => isset($r['dateHeureDebutEvent']) ? date('Y-m-d', strtotime($r['dateHeureDebutEvent'])) : (isset($r['date_evt']) ? $r['date_evt'] : ''),
            'heure_debut_evt' => isset($r['dateHeureDebutEvent']) ? date('H:i', strtotime($r['dateHeureDebutEvent'])) : (isset($r['heure_debut_evt']) ? $r['heure_debut_evt'] : ''),
            'heure_fin_evt' => isset($r['dateHeureFinEvent']) ? date('H:i', strtotime($r['dateHeureFinEvent'])) : (isset($r['heure_fin_evt']) ? $r['heure_fin_evt'] : ''),
            'lieu_evt' => isset($r['lieuEvent']) ? $r['lieuEvent'] : (isset($r['lieu_evt']) ? $r['lieu_evt'] : ''),
            'categorie_evt' => isset($r['typeEvent']) ? $r['typeEvent'] : (isset($r['categorie_evt']) ? $r['categorie_evt'] : ''),
        ];
    }

    public function read_all_by_date() {
        $bdd = Database::getConnexion();
        $req = "SELECT * FROM EVENEMENT ORDER BY dateHeureDebutEvent ASC";
        $etat = $bdd->prepare($req);
        $etat->execute();
        $rows = $etat->fetchAll(PDO::FETCH_ASSOC);
        $etat->closeCursor();
        $data = [];
        foreach($rows as $r) {
            $data[] = [
                'id_evenement' => isset($r['idEvent']) ? $r['idEvent'] : null,
                'titre_evt' => isset($r['titreEvent']) ? $r['titreEvent'] : '',
                'date_evt' => isset($r['dateHeureDebutEvent']) ? date('Y-m-d', strtotime($r['dateHeureDebutEvent'])) : '',
                'heure_debut_evt' => isset($r['dateHeureDebutEvent']) ? date('H:i', strtotime($r['dateHeureDebutEvent'])) : '',
                'heure_fin_evt' => isset($r['dateHeureFinEvent']) ? date('H:i', strtotime($r['dateHeureFinEvent'])) : '',
                'lieu_evt' => isset($r['lieuEvent']) ? $r['lieuEvent'] : '',
                'categorie_evt' => isset($r['typeEvent']) ? $r['typeEvent'] : '',
            ];
        }
        return $data;
    }

    public function read_by_title_evt() {
        $bdd = Database::getConnexion();
        $req = "SELECT * FROM EVENEMENT WHERE titreEvent LIKE :titre_evt";
        $etat = $bdd->prepare($req);
        $etat->bindParam(":titre_evt", $this->titre_evt);
        $etat->execute();
        $rows = $etat->fetchAll(PDO::FETCH_ASSOC);
        $etat->closeCursor();
        $data = [];
        foreach($rows as $r) {
            $data[] = [
                'id_evenement' => isset($r['idEvent']) ? $r['idEvent'] : null,
                'titre_evt' => isset($r['titreEvent']) ? $r['titreEvent'] : '',
                'date_evt' => isset($r['dateHeureDebutEvent']) ? date('Y-m-d', strtotime($r['dateHeureDebutEvent'])) : '',
                'heure_debut_evt' => isset($r['dateHeureDebutEvent']) ? date('H:i', strtotime($r['dateHeureDebutEvent'])) : '',
                'heure_fin_evt' => isset($r['dateHeureFinEvent']) ? date('H:i', strtotime($r['dateHeureFinEvent'])) : '',
                'lieu_evt' => isset($r['lieuEvent']) ? $r['lieuEvent'] : '',
                'categorie_evt' => isset($r['typeEvent']) ? $r['typeEvent'] : '',
            ];
        }
        return $data;
    }
}
?>