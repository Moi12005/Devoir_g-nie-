<?php
/**
 * Configuration de la connexion à la base de données
 * GESTION_BY_Orphelie
 */

// Paramètres de connexion
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_by_orphelie');
define('DB_USER', 'root');
define('DB_PASS', '');

// Fonction pour établir la connexion
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    }
}
?>