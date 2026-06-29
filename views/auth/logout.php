<?php
session_start();

// Vérifier si une session existe
if(isset($_SESSION['user_id'])) {
    // Détruire toutes les variables de session
    $_SESSION = array();
    
    // Détruire le cookie de session si existant
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Détruire la session
    session_destroy();
}

// Rediriger vers la page de connexion
header('Location: /budget-management/views/auth/login.php');
exit();
?>
