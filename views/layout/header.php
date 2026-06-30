<?php
if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}
$user_nom = $_SESSION['user_nom'] ?? 'Utilisateur';
$user_role = $_SESSION['user_role'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    <style>
        /* ===== COULEURS ===== */
        :root {
            --primary: #1a2a6c;
            --secondary: #5b3cc4;
            --accent: #2d9cdb;
            --bg: #0a1628;
            --text: #ffffff;
            --text-muted: rgba(255,255,255,0.5);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --border: rgba(255,255,255,0.06);
            --shadow: 0 4px 30px rgba(0,0,0,0.2);
            --radius: 16px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }
        a { text-decoration: none; }

        /* ===== FOND D'IMAGE GLOBAL ===== */
        .page-wrapper {
            position: relative;
            min-height: 100vh;
            background: var(--bg);
            overflow: hidden;
            padding-left: 260px;
        }

        .page-wrapper::before {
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
            pointer-events: none;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }

        .page-wrapper .glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.12;
            animation: pulseGlow 6s ease-in-out infinite alternate;
            z-index: 0;
            pointer-events: none;
        }
        .page-wrapper .glow.g1 {
            width: 400px;
            height: 400px;
            background: #1a2a6c;
            top: -100px;
            right: -100px;
        }
        .page-wrapper .glow.g2 {
            width: 300px;
            height: 300px;
            background: #5b3cc4;
            bottom: -50px;
            left: 10%;
            animation-delay: 2s;
        }
        .page-wrapper .glow.g3 {
            width: 200px;
            height: 200px;
            background: #2d9cdb;
            top: 40%;
            right: 5%;
            animation-delay: 4s;
        }

        @keyframes pulseGlow {
            0% { transform: scale(1) translate(0, 0); opacity: 0.12; }
            100% { transform: scale(1.4) translate(-30px, 30px); opacity: 0.2; }
        }

        .page-wrapper .float-element {
            position: absolute;
            color: rgba(255,255,255,0.03);
            font-weight: 900;
            font-size: 5rem;
            letter-spacing: -5px;
            animation: floatUp 15s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }
        .page-wrapper .float-element.f1 { top: 10%; left: 5%; font-size: 7rem; animation-delay: 0s; }
        .page-wrapper .float-element.f2 { bottom: 20%; right: 5%; font-size: 6rem; animation-delay: 3s; }
        .page-wrapper .float-element.f3 { top: 50%; left: 15%; font-size: 4rem; animation-delay: 6s; opacity: 0.02; }

        @keyframes floatUp {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(2deg); }
            75% { transform: translateY(20px) rotate(-2deg); }
        }

        .page-content {
            position: relative;
            z-index: 1;
            padding: 24px 32px;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, rgba(26, 42, 108, 0.95) 0%, rgba(45, 27, 105, 0.95) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255,255,255,0.04);
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .sidebar .brand {
            font-size: 1.3rem;
            font-weight: 800;
            color: #fff;
            padding: 0 12px 24px 12px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .brand i {
            color: rgba(255,255,255,0.4);
        }
        .sidebar .nav { flex: 1; margin-top: 20px; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.4);
            padding: 10px 14px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar .nav-link i { width: 20px; text-align: center; font-size: 1rem; }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,0.06); }
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.08);
            font-weight: 600;
            box-shadow: inset 3px 0 0 rgba(255,255,255,0.15);
        }
        .sidebar .nav-link .badge {
            margin-left: auto;
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.4);
            font-weight: 500;
            font-size: 0.6rem;
            padding: 2px 10px;
            border-radius: 20px;
        }
        .sidebar .user-section {
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 16px;
            margin-top: 8px;
        }
        .sidebar .user-section .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            border-radius: 10px;
            transition: 0.2s;
            cursor: pointer;
        }
        .sidebar .user-section .user-info:hover { background: rgba(255,255,255,0.04); }
        .sidebar .user-section .user-info .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .sidebar .user-section .user-info .user-details .name {
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            line-height: 1.2;
        }
        .sidebar .user-section .user-info .user-details .role {
            color: rgba(255,255,255,0.3);
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .sidebar .user-section .logout-btn {
            display: block;
            color: rgba(255,255,255,0.3);
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            transition: 0.2s;
            margin-top: 6px;
        }
        .sidebar .user-section .logout-btn:hover {
            color: #fff;
            background: rgba(255,255,255,0.06);
        }

        /* ===== TOGGLE ===== */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 16px;
            left: 16px;
            z-index: 1100;
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 1.2rem;
            color: #fff;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .sidebar-toggle:hover { background: rgba(255,255,255,0.1); }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .page-wrapper { padding-left: 0; }
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .sidebar-toggle { display: block; }
            .page-content { padding: 80px 16px 24px; }
        }
        @media (max-width: 576px) {
            .sidebar { width: 100%; padding: 16px; }
            .page-content { padding: 76px 12px 16px; }
            .page-wrapper .float-element { display: none; }
            .page-wrapper .glow { opacity: 0.06; }
        }

        /* ===== ALERTE ===== */
        .alert-glass {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            color: rgba(255,255,255,0.8);
            padding: 14px 20px;
        }
        .alert-glass .btn-close {
            filter: invert(1) brightness(0.5);
        }

        /* ===== CARTES GLASS ===== */
        .card-glass {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .card-glass:hover {
            border-color: rgba(255,255,255,0.1);
        }

        /* ===== TABLEAU GLASS ===== */
        .table-glass {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        .table-glass thead th {
            text-align: left;
            font-weight: 600;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            font-size: 0.6rem;
            letter-spacing: 0.5px;
            padding: 10px 12px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            background: rgba(255,255,255,0.02);
        }
        .table-glass tbody td {
            padding: 12px 12px;
            border-bottom: 1px solid rgba(255,255,255,0.03);
            color: rgba(255,255,255,0.8);
            vertical-align: middle;
        }
        .table-glass tbody tr:hover { background: rgba(255,255,255,0.03); }
        .table-glass tbody tr:last-child td { border-bottom: none; }
        .table-glass tbody td strong { color: #fff; }

        /* ===== BOUTONS ===== */
        .btn-primary-glass {
            background: linear-gradient(135deg, #1a2a6c, #5b3cc4);
            color: #fff;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            transition: 0.3s;
        }
        .btn-primary-glass:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(91, 60, 196, 0.3);
            color: #fff;
        }

        .btn-outline-glass {
            background: transparent;
            color: rgba(255,255,255,0.7);
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            border: 1px solid rgba(255,255,255,0.1);
            transition: 0.3s;
        }
        .btn-outline-glass:hover {
            background: rgba(255,255,255,0.05);
            color: #fff;
            border-color: rgba(255,255,255,0.2);
        }

        /* ===== STATUS BADGE ===== */
        .status-badge {
            display: inline-block;
            padding: 3px 14px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .status-badge.brouillon {
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.4);
        }
        .status-badge.soumis {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
        }
        .status-badge.valide_controleur {
            background: rgba(45, 156, 219, 0.15);
            color: #60a5fa;
        }
        .status-badge.approuve_direction {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
        }
        /* ===== STATUTS REJETÉS ===== */
        .status-badge.rejete_controleur {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
        }
        .status-badge.rejete_direction {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
        }

        /* ===== FORMULAIRES GLASS ===== */
        .form-control-glass {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 12px 16px;
            color: #fff;
            transition: 0.3s;
        }
        .form-control-glass:focus {
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.15);
            box-shadow: 0 0 0 4px rgba(255,255,255,0.02);
            color: #fff;
        }
        .form-control-glass::placeholder { color: rgba(255,255,255,0.3); }

        .form-label-glass {
            color: rgba(255,255,255,0.6);
            font-weight: 600;
            font-size: 0.8rem;
            margin-bottom: 4px;
        }

        select.form-control-glass option { background: #1a1a2e; color: #fff; }
    </style>
</head>
<body>

<!-- ===== TOGGLE SIDEBAR ===== -->
<button class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</button>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <i class="fas fa-chart-simple"></i>
        <span>Budget Management</span>
    </div>

    <nav class="nav flex-column">
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="/budget-management/views/dashboard/index.php">
            <i class="fas fa-home"></i> Tableau de bord
        </a>

        <!-- ✅ BUDGETS - Visible pour Admin, Controleur, Responsable, Direction -->
        <?php if(in_array($user_role, ['admin', 'controleur', 'responsable', 'direction'])): ?>
        <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'budgets') !== false ? 'active' : '' ?>" href="/budget-management/views/budgets/liste.php">
            <i class="fas fa-coins"></i> Budgets
            <span class="badge">Gérer</span>
        </a>
        <?php endif; ?>

        <!-- ✅ RÉALISATIONS - Visible pour Admin et Responsable -->
        <?php if(in_array($user_role, ['admin', 'responsable'])): ?>
        <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'realisations') !== false ? 'active' : '' ?>" href="/budget-management/views/realisations/saisie.php">
            <i class="fas fa-pen"></i> Réalisations
        </a>
        <?php endif; ?>

        <!-- ✅ ANALYSE - Visible pour Admin, Controleur, Direction -->
        <?php if(in_array($user_role, ['admin', 'controleur', 'direction'])): ?>
        <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'analyses') !== false ? 'active' : '' ?>" href="/budget-management/views/analyses/ecarts.php">
            <i class="fas fa-chart-bar"></i> Analyse
        </a>
        <?php endif; ?>

        <!-- ✅ CENTRES - Visible uniquement pour Admin -->
        <?php if($user_role == 'admin'): ?>
        <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'centres') !== false ? 'active' : '' ?>" href="/budget-management/views/centres/gestion.php">
            <i class="fas fa-building"></i> Centres
        </a>
        <?php endif; ?>

        <!-- ✅ AUDIT - Visible uniquement pour Admin -->
        <?php if($user_role == 'admin'): ?>
        <a class="nav-link <?= strpos($_SERVER['PHP_SELF'], 'audit') !== false ? 'active' : '' ?>" href="/budget-management/views/audit/historique.php">
            <i class="fas fa-history"></i> Audit
        </a>
        <?php endif; ?>
    </nav>

    <div class="user-section">
        <div class="user-info">
            <div class="avatar"><?= strtoupper(substr($user_nom, 0, 1)) ?></div>
            <div class="user-details">
                <div class="name"><?= htmlspecialchars($user_nom) ?></div>
                <div class="role"><?= $user_role ?></div>
            </div>
        </div>
        <a class="logout-btn" href="/budget-management/views/auth/logout.php">
            <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
        </a>
    </div>
</aside>

<!-- ===== WRAPPER AVEC FOND ===== -->
<div class="page-wrapper">

    <!-- Éléments de fond -->
    <div class="glow g1"></div>
    <div class="glow g2"></div>
    <div class="glow g3"></div>
    <div class="float-element f1">€ 2.4M</div>
    <div class="float-element f2">📊 85%</div>
    <div class="float-element f3">📈 +12%</div>

    <!-- ===== PAGE CONTENT ===== -->
    <div class="page-content">

        <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-glass alert-dismissible fade show">
            <i class="fas fa-info-circle me-2"></i> <?= htmlspecialchars($_SESSION['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>