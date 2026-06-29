<?php
session_start();

if(isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/dashboard/index.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$erreur = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user->mot_de_passe)) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_nom'] = $user->nom;
        $_SESSION['user_role'] = $user->role;
        audit_log($user->id, "Connexion", "utilisateurs");
        header('Location: /budget-management/views/dashboard/index.php');
        exit();
    } else {
        $erreur = "Email ou mot de passe incorrect !";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Budget Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #0a1628;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* ===== FOND AVEC EFFETS ===== */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridMove 20s linear infinite;
            z-index: 0;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }

        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(26, 42, 108, 0.15), transparent 70%);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            z-index: 0;
            animation: pulseGlow 8s ease-in-out infinite alternate;
        }

        @keyframes pulseGlow {
            0% { transform: scale(1) translate(0, 0); opacity: 0.3; }
            100% { transform: scale(1.3) translate(-30px, 30px); opacity: 0.6; }
        }

        .login-container {
            position: relative;
            z-index: 1;
            max-width: 400px;
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 48px 36px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .login-container .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-container .brand .logo-icon {
            background: linear-gradient(135deg, #1a2a6c, #5b3cc4);
            color: #fff;
            font-weight: 800;
            font-size: 1.2rem;
            padding: 8px 18px;
            border-radius: 12px;
            display: inline-block;
            margin-bottom: 12px;
            box-shadow: 0 4px 20px rgba(91, 60, 196, 0.3);
        }

        .login-container .brand h2 {
            font-weight: 800;
            font-size: 1.6rem;
            color: #fff;
            margin: 0;
        }

        .login-container .brand h2 span {
            color: #8b7cf7;
        }

        .login-container .brand p {
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.85rem;
            margin-top: 4px;
        }

        .login-container .form-label {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 600;
            font-size: 0.8rem;
            margin-bottom: 4px;
        }

        .login-container .form-control {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            padding: 12px 16px;
            color: #fff;
            font-size: 0.95rem;
            transition: 0.3s;
        }

        .login-container .form-control:focus {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.02);
            color: #fff;
        }

        .login-container .form-control::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        .login-container .btn-login {
            background: linear-gradient(135deg, #1a2a6c, #5b3cc4);
            color: #fff;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            width: 100%;
            transition: 0.3s;
            margin-top: 8px;
        }

        .login-container .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(91, 60, 196, 0.3);
        }

        .login-container .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: #f87171;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 16px;
        }

        .login-container .footer-text {
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.15);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 480px) {
            .login-container {
                padding: 32px 20px;
            }
            .login-container .brand h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

<div class="login-container">

    <div class="brand">
        <div class="logo-icon">BM</div>
        <h2><span>Budget</span> Management</h2>
        <p>Pilotage budgétaire</p>
    </div>

    <?php if($erreur): ?>
    <div class="error-message">
        <i class="fas fa-exclamation-circle me-2"></i> <?= $erreur ?>
    </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label"><i class="fas fa-envelope me-2" style="color:rgba(255,255,255,0.15);"></i>Email</label>
            <input type="email" name="email" class="form-control" placeholder="admin@budget.com" required>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="fas fa-lock me-2" style="color:rgba(255,255,255,0.15);"></i>Mot de passe</label>
            <input type="password" name="password" class="form-control" placeholder="password123" required>
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-arrow-right me-2"></i>Se connecter
        </button>
    </form>

    <div class="footer-text">
        <i class="fas fa-lock me-1" style="opacity:0.3;"></i> Connexion sécurisée
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>