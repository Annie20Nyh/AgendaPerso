<?php
require_once(__DIR__ . "/../Config/Database.php");

/**
 * CLASSE ETUDIANTMODEL : Modèle gérant l'accès aux données des étudiants dans la base.
 * Elle contient les méthodes CRUD (Create, Read, Update, Delete) liées à la table ETUDIANT.
 */
class EtudiantModel {

    /**
     * Enregistrer un nouvel étudiant dans la base de données.
     */
    public static function create($nomEtudiant, $prenomEtudiant, $emailEtudiant, $motDePasse, $telephone, $universite, $filiere, $niveau) {
        try {
            $bdd = Database::getConnexion();
            
            // Génération dynamique du prochain identifiant unique (ex: ETU-00003)
            $idEtudiant = self::generateNextId($bdd);
            
            // Requête SQL avec marqueurs nommés (ex: :nom, :email) pour éviter les injections SQL
            $req = "INSERT INTO ETUDIANT (idEtudiant, nomEtudiant, prenomEtudiant, emailEtudiant, motDePasse, statOrganisation, telephone, universite, filiere, niveau) VALUES (:id, :nom, :prenom, :email, :motDePasse, :statOrganisation, :telephone, :universite, :filiere, :niveau)";
            
            $stmt = $bdd->prepare($req);
            
            // Liaison des valeurs réelles aux marqueurs SQL avec spécification du type (PDO::PARAM_STR)
            $stmt->bindValue(":id", $idEtudiant, PDO::PARAM_STR);
            $stmt->bindValue(":nom", $nomEtudiant, PDO::PARAM_STR);
            $stmt->bindValue(":prenom", $prenomEtudiant, PDO::PARAM_STR);
            $stmt->bindValue(":email", $emailEtudiant, PDO::PARAM_STR);
            $stmt->bindValue(":motDePasse", $motDePasse, PDO::PARAM_STR);
            $stmt->bindValue(":statOrganisation", 0.00); // Valeur par défaut
            $stmt->bindValue(":telephone", $telephone, PDO::PARAM_STR);
            $stmt->bindValue(":universite", $universite, PDO::PARAM_STR);
            $stmt->bindValue(":filiere", $filiere, PDO::PARAM_STR);
            $stmt->bindValue(":niveau", $niveau, PDO::PARAM_STR);
            
            $stmt->execute(); // Exécution de la requête
            return true;
        } catch (Exception $e) {
            // Sauvegarde de l'erreur dans la session pour permettre de la déboguer dans le controleur
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['db_error'] = $e->getMessage();
            return false;
        }
    }

    /**
     * Mettre à jour les informations du profil d'un étudiant existant (y compris la photo si spécifiée).
     */
    public static function update($idEtudiant, $nomEtudiant, $prenomEtudiant, $emailEtudiant, $telephone, $universite, $filiere, $niveau, $photo = null) {
        try {
            $bdd = Database::getConnexion();
            if ($photo !== null) {
                $req = "UPDATE ETUDIANT SET nomEtudiant = :nom, prenomEtudiant = :prenom, emailEtudiant = :email, telephone = :telephone, universite = :universite, filiere = :filiere, niveau = :niveau, photo = :photo WHERE idEtudiant = :id";
            } else {
                $req = "UPDATE ETUDIANT SET nomEtudiant = :nom, prenomEtudiant = :prenom, emailEtudiant = :email, telephone = :telephone, universite = :universite, filiere = :filiere, niveau = :niveau WHERE idEtudiant = :id";
            }
            
            $stmt = $bdd->prepare($req);
            $stmt->bindValue(":nom", $nomEtudiant, PDO::PARAM_STR);
            $stmt->bindValue(":prenom", $prenomEtudiant, PDO::PARAM_STR);
            $stmt->bindValue(":email", $emailEtudiant, PDO::PARAM_STR);
            $stmt->bindValue(":telephone", $telephone, PDO::PARAM_STR);
            $stmt->bindValue(":universite", $universite, PDO::PARAM_STR);
            $stmt->bindValue(":filiere", $filiere, PDO::PARAM_STR);
            $stmt->bindValue(":niveau", $niveau, PDO::PARAM_STR);
            if ($photo !== null) {
                $stmt->bindValue(":photo", $photo, PDO::PARAM_STR);
            }
            $stmt->bindValue(":id", $idEtudiant, PDO::PARAM_STR);
            
            return $stmt->execute();
        } catch (Exception $e) {
            error_log('EtudiantModel::update error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Rechercher un étudiant dans la base de données via son adresse email.
     * Utile pour la connexion et pour éviter les doublons à l'inscription.
     */
    public static function findByEmail($emailEtudiant) {
        try {
            $bdd = Database::getConnexion();
            $req = "SELECT * FROM ETUDIANT WHERE emailEtudiant = :email LIMIT 1";
            $stmt = $bdd->prepare($req);
            $stmt->bindValue(":email", $emailEtudiant, PDO::PARAM_STR);
            $stmt->execute();
            
            $row = $stmt->fetch(PDO::FETCH_ASSOC); // Récupère la première ligne correspondante sous forme de tableau associatif
            $stmt->closeCursor(); // Ferme le curseur pour libérer la connexion
            
            return $row ?: null; // Retourne le tableau de l'étudiant, ou null s'il n'y a aucun résultat
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * MÉTHODE PRIVÉE : Générer un identifiant unique séquentiel (ex: ETU-00001, ETU-00002...).
     * Récupère le dernier identifiant enregistré et l'incrémente de 1.
     */
    private static function generateNextId($bdd) {
        $req = "SELECT idEtudiant FROM ETUDIANT ORDER BY idEtudiant DESC LIMIT 1";
        $stmt = $bdd->prepare($req);
        $stmt->execute();
        $last = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        
        if (!$last || !isset($last['idEtudiant'])) {
            return 'ETU-00001'; // Si la table est vide, on commence à 1
        }
        
        // On récupère le nombre après "ETU-" (ex: pour "ETU-00005", substr retourne "00005" => intval donne 5)
        $number = intval(substr($last['idEtudiant'], 4));
        // Retourne le nouveau format avec 5 chiffres complétés par des zéros (ex: ETU-00006)
        return sprintf('ETU-%05d', $number + 1);
    }
}
?>
