<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'budget_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    // Connexion avec PDO (requêtes préparées obligatoires)
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    // Active le mode d'erreur exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Retourne les résultats sous forme d'objet
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch(PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// Fonction pour enregistrer les logs d'audit
function audit_log($utilisateur_id, $action, $table_cible = null) {
    global $pdo;
    $sql = "INSERT INTO audit_logs (utilisateur_id, action, table_cible) VALUES (:user, :action, :table)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':user' => $utilisateur_id,
        ':action' => $action,
        ':table' => $table_cible
    ]);
}
?>
