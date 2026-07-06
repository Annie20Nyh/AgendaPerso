<?php
/**
 * CLASSE DATABASE : Gestion de la connexion à la base de données MySQL via PDO.
 * Cette classe utilise une approche similaire au design pattern "Singleton"
 * pour s'assurer qu'une seule et unique connexion PDO est ouverte durant l'exécution du script.
 */
class Database {
    // Variable statique pour stocker l'unique instance de connexion PDO
    public static $connex;

    /**
     * Méthode statique pour récupérer la connexion active.
     * Si elle n'existe pas encore, elle est initialisée.
     */
    public static function getConnexion() {
        if(self::$connex == null) {
            try {
                // Chaîne de connexion (DSN) : définit le type de base (mysql), l'hôte (localhost/127.0.0.1) et le nom de la base
                $dsn = "mysql:host=127.0.0.1;dbname=gestion_etudiante2;charset=utf8";
                $login = "root"; // Identifiant par défaut sous XAMPP
                $mdp = "";      // Mot de passe vide par défaut sous XAMPP
                
                // Initialisation de la connexion PDO
                self::$connex = new PDO($dsn, $login, $mdp);
                
                // Configurer PDO pour lever des exceptions en cas d'erreurs SQL
                self::$connex->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Configurer PDO pour retourner les résultats sous forme de tableau associatif par défaut
                self::$connex->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
                // Forcer l'encodage UTF-8 pour éviter les problèmes d'accents
                self::$connex->exec("SET NAMES utf8");
            } catch (PDOException $e) {
                // Si la connexion échoue, on affiche un message clair
                die("ERREUR DE CONNEXION À LA BASE DE DONNÉES : " . $e->getMessage());
            }
        }
        return self::$connex;
    }
}
?>