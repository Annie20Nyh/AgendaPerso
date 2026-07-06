<?php
require_once(__DIR__ . "/../Config/Database.php");

class TacheModel {
    private $id_tache;
    private $idEtudiant;
    private $nom_tache;
    private $type_tache;
    private $priorite_tache;
    private $tache_est_terminer;
    private $deadline_tache;

    //================================les getters==============================
    public function get_id_tache() {
        return $this->id_tache;
    }
    public function get_idEtudiant() {
        return $this->idEtudiant;
    }
    public function get_nom_tache() {
        return $this->nom_tache;
    }
    public function get_type_tache() {
        return $this->type_tache;
    }
    public function get_priorite_tache() {
        return $this->priorite_tache;
    }
    public function get_tache_est_terminer() {
        return $this->tache_est_terminer;
    }
    public function get_deadline_tache() {
        return $this->deadline_tache;
    }

    //================================les setters==============================
    public function set_id_tache($id_tache) {
        $this->id_tache = $id_tache;
    }
    public function set_idEtudiant($idEtudiant) {
        $this->idEtudiant = $idEtudiant;
    }
    public function set_nom_tache($nom_tache) {
        $this->nom_tache = $nom_tache;
    }
    public function set_type_tache($type_tache) {
        $this->type_tache = $type_tache;
    }
    public function set_priorite_tache($priorite_tache) {
        $this->priorite_tache = $priorite_tache;
    }
    public function set_tache_est_terminer($tache_est_terminer) {
        $this->tache_est_terminer = $tache_est_terminer;
    }
    public function set_deadline_tache($deadline_tache) {
        $this->deadline_tache = $deadline_tache;
    }

    //================================les functions==============================
    public function create() {
        try {
            $bdd = Database::getConnexion();
            // Génération de l'identifiant unique TCH-XXXXX
            $stmt = $bdd->prepare("SELECT idTache FROM TACHE ORDER BY idTache DESC LIMIT 1");
            $stmt->execute();
            $last = $stmt->fetch(PDO::FETCH_ASSOC);
            $stmt->closeCursor();
            if (!$last || !isset($last['idTache'])) {
                $id = 'TCH-00001';
            } else {
                $number = intval(substr($last['idTache'], 4));
                $id = sprintf('TCH-%05d', $number + 1);
            }

            $req = "INSERT INTO TACHE (idTache, idEtudiant, nomTache, typeTache, prioriteTache, deadlineTache, tacheEstTerminer) 
                    VALUES (:idTache, :idEtudiant, :nomTache, :typeTache, :prioriteTache, :deadlineTache, :tacheEstTerminer)";
            $etat = $bdd->prepare($req);
            $etat->bindValue(":idTache", $id, PDO::PARAM_STR);
            $etat->bindValue(":idEtudiant", $this->idEtudiant, PDO::PARAM_STR);
            $etat->bindValue(":nomTache", $this->nom_tache, PDO::PARAM_STR);
            $etat->bindValue(":typeTache", $this->type_tache, PDO::PARAM_STR);
            $etat->bindValue(":prioriteTache", $this->priorite_tache, PDO::PARAM_STR);
            $etat->bindValue(":deadlineTache", $this->deadline_tache, PDO::PARAM_STR);
            $etat->bindValue(":tacheEstTerminer", $this->tache_est_terminer ? 1 : 0, PDO::PARAM_INT);
            $etat->execute();
            $etat->closeCursor();
            return true;
        } catch(Exception $e) {
            error_log('TacheModel::create ERROR: ' . $e->getMessage() . ' | Data: nomTache=' . $this->nom_tache . ', type=' . $this->type_tache . ', priorite=' . $this->priorite_tache . ', deadline=' . $this->deadline_tache . ', idEtudiant=' . $this->idEtudiant);
            return false;
        }
    }

    public function update() {
        try {
            $bdd = Database::getConnexion();
            $req = "UPDATE TACHE SET nomTache = :nomTache, typeTache = :typeTache, prioriteTache = :prioriteTache, 
                    deadlineTache = :deadlineTache, tacheEstTerminer = :tacheEstTerminer WHERE idTache = :idTache";
            $etat = $bdd->prepare($req);
            $etat->bindValue(":idTache", $this->id_tache, PDO::PARAM_STR);
            $etat->bindValue(":nomTache", $this->nom_tache, PDO::PARAM_STR);
            $etat->bindValue(":typeTache", $this->type_tache, PDO::PARAM_STR);
            $etat->bindValue(":prioriteTache", $this->priorite_tache, PDO::PARAM_STR);
            $etat->bindValue(":deadlineTache", $this->deadline_tache, PDO::PARAM_STR);
            $etat->bindValue(":tacheEstTerminer", $this->tache_est_terminer ? 1 : 0, PDO::PARAM_INT);
            $etat->execute();
            $etat->closeCursor();
            return true;
        } catch(Exception $e) {
            error_log('TacheModel::update error: ' . $e->getMessage());
            return false;
        }
    }

    public function updateStatusOnly() {
        try {
            $bdd = Database::getConnexion();
            $req = "UPDATE TACHE SET tacheEstTerminer = :tacheEstTerminer WHERE idTache = :idTache";
            $etat = $bdd->prepare($req);
            $etat->bindValue(":idTache", $this->id_tache, PDO::PARAM_STR);
            $etat->bindValue(":tacheEstTerminer", $this->tache_est_terminer ? 1 : 0, PDO::PARAM_INT);
            $etat->execute();
            $etat->closeCursor();
            return true;
        } catch(Exception $e) {
            error_log('TacheModel::updateStatusOnly error: ' . $e->getMessage());
            return false;
        }
    }

    public function delete() {
        try {
            $bdd = Database::getConnexion();
            $req = "DELETE FROM TACHE WHERE idTache = :idTache";
            $etat = $bdd->prepare($req);
            $etat->bindValue(":idTache", $this->id_tache, PDO::PARAM_STR);
            $etat->execute();
            $etat->closeCursor();
            return true;
        } catch(Exception $e) {
            return false;
        }
    }

    //================================les listes de lecture==============================
    public function read_all() {
        try {
            $bdd = Database::getConnexion();
            $req = "SELECT * FROM TACHE WHERE idEtudiant = :idEtudiant ORDER BY deadlineTache ASC";
            $etat = $bdd->prepare($req);
            $etat->bindValue(":idEtudiant", $this->idEtudiant, PDO::PARAM_STR);
            $etat->execute();
            $rows = $etat->fetchAll(PDO::FETCH_ASSOC);
            $etat->closeCursor();
            
            $data = [];
            foreach($rows as $r) {
                $data[] = [
                    'id_tache' => $r['idTache'],
                    'idEtudiant' => $r['idEtudiant'],
                    'nom_tache' => $r['nomTache'],
                    'type_tache' => $r['typeTache'],
                    'priorite_tache' => $r['prioriteTache'],
                    'tache_est_terminer' => (bool)$r['tacheEstTerminer'],
                    'deadline_tache' => $r['deadlineTache']
                ];
            }
            return $data;
        } catch(Exception $e) {
            return [];
        }
    }

    public function read_one() {
        try {
            $bdd = Database::getConnexion();
            $req = "SELECT * FROM TACHE WHERE idTache = :idTache";
            $etat = $bdd->prepare($req);
            $etat->bindValue(":idTache", $this->id_tache, PDO::PARAM_STR);
            $etat->execute();
            $row = $etat->fetch(PDO::FETCH_ASSOC);
            $etat->closeCursor();
            
            if (!$row) return null;
            
            return [
                'id_tache' => $row['idTache'],
                'idEtudiant' => $row['idEtudiant'],
                'nom_tache' => $row['nomTache'],
                'type_tache' => $row['typeTache'],
                'priorite_tache' => $row['prioriteTache'],
                'tache_est_terminer' => (bool)$row['tacheEstTerminer'],
                'deadline_tache' => $row['deadlineTache']
            ];
        } catch(Exception $e) {
            return null;
        }
    }
}
?>