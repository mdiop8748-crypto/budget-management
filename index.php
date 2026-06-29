<?php
session_start();

if(isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/dashboard/index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Budget Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet"/>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0a1628;
            color: #fff;
            overflow-x: hidden;
        }
        a { text-decoration: none; }

        /* ===== ANIMATION FOND ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            background: #0a1628;
            overflow: hidden;
            padding: 120px 0 80px;
        }

        /* ===== IMAGE DE FOND (CSS PUR AVEC ÉLÉMENTS BUDGÉTAIRES) ===== */
        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        /* ===== GRID DE FOND (LIGNES DE TABLEAU) ===== */
        .hero-bg .grid-lines {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }

        /* ===== CERCLE DE LUMIÈRE ===== */
        .hero-bg .glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: pulseGlow 6s ease-in-out infinite alternate;
        }
        .hero-bg .glow.g1 {
            width: 400px;
            height: 400px;
            background: #1a2a6c;
            top: -100px;
            right: -100px;
        }
        .hero-bg .glow.g2 {
            width: 300px;
            height: 300px;
            background: #5b3cc4;
            bottom: -50px;
            left: 20%;
            animation-delay: 2s;
        }
        .hero-bg .glow.g3 {
            width: 200px;
            height: 200px;
            background: #2d9cdb;
            top: 40%;
            right: 10%;
            animation-delay: 4s;
        }

        @keyframes pulseGlow {
            0% { transform: scale(1) translate(0, 0); opacity: 0.3; }
            100% { transform: scale(1.4) translate(-30px, 30px); opacity: 0.5; }
        }

        /* ===== ÉLÉMENTS FLOATING (CHIFFRES, GRAPHIQUES, BUDGETS) ===== */
        .hero-bg .float-element {
            position: absolute;
            color: rgba(255,255,255,0.06);
            font-weight: 900;
            font-size: 6rem;
            letter-spacing: -5px;
            animation: floatUp 15s ease-in-out infinite;
            pointer-events: none;
        }
        .hero-bg .float-element.f1 {
            top: 10%;
            left: 5%;
            font-size: 8rem;
            animation-delay: 0s;
        }
        .hero-bg .float-element.f2 {
            bottom: 20%;
            right: 5%;
            font-size: 7rem;
            animation-delay: 3s;
        }
        .hero-bg .float-element.f3 {
            top: 50%;
            left: 15%;
            font-size: 5rem;
            animation-delay: 6s;
            opacity: 0.04;
        }
        .hero-bg .float-element.f4 {
            bottom: 30%;
            left: 40%;
            font-size: 9rem;
            animation-delay: 9s;
            opacity: 0.03;
        }

        @keyframes floatUp {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(2deg); }
            75% { transform: translateY(20px) rotate(-2deg); }
        }

        /* ===== PETITS TABLEAUX/BUDGETS EN ARRIÈRE-PLAN ===== */
        .hero-bg .mini-chart {
            position: absolute;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.04);
            border-radius: 12px;
            padding: 16px;
            backdrop-filter: blur(4px);
            animation: floatChart 12s ease-in-out infinite;
        }
        .hero-bg .mini-chart.mc1 {
            top: 15%;
            right: 25%;
            width: 140px;
            animation-delay: 0s;
        }
        .hero-bg .mini-chart.mc2 {
            bottom: 25%;
            left: 10%;
            width: 120px;
            animation-delay: 4s;
        }
        .hero-bg .mini-chart.mc3 {
            top: 45%;
            right: 5%;
            width: 100px;
            animation-delay: 8s;
        }

        .hero-bg .mini-chart .bars {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 6px;
            height: 50px;
        }
        .hero-bg .mini-chart .bars .bar {
            width: 12px;
            border-radius: 4px 4px 0 0;
            background: rgba(255,255,255,0.1);
            transition: 0.3s;
        }
        .hero-bg .mini-chart .bars .bar:nth-child(1) { height: 30px; background: rgba(26, 42, 108, 0.4); }
        .hero-bg .mini-chart .bars .bar:nth-child(2) { height: 45px; background: rgba(91, 60, 196, 0.4); }
        .hero-bg .mini-chart .bars .bar:nth-child(3) { height: 25px; background: rgba(45, 156, 219, 0.4); }
        .hero-bg .mini-chart .bars .bar:nth-child(4) { height: 38px; background: rgba(26, 42, 108, 0.4); }
        .hero-bg .mini-chart .bars .bar:nth-child(5) { height: 20px; background: rgba(91, 60, 196, 0.4); }

        .hero-bg .mini-chart .label {
            color: rgba(255,255,255,0.15);
            font-size: 0.5rem;
            text-align: center;
            margin-top: 6px;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-weight: 600;
        }

        @keyframes floatChart {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(1deg); }
        }

        /* ===== CONTENU PRINCIPAL ===== */
        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-content .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .hero-content .brand .logo-icon {
            background: linear-gradient(135deg, #1a2a6c, #5b3cc4);
            color: #fff;
            font-weight: 900;
            font-size: 1.2rem;
            padding: 8px 16px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(91, 60, 196, 0.3);
        }
        .hero-content .brand .logo-text {
            font-weight: 800;
            font-size: 1.6rem;
            color: #fff;
            letter-spacing: -0.5px;
        }
        .hero-content .brand .logo-text span {
            color: #8b7cf7;
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -1.5px;
            color: #fff;
        }
        .hero-content h1 span {
            background: linear-gradient(135deg, #8b7cf7, #2d9cdb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-content p {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.6);
            line-height: 1.8;
            max-width: 480px;
            margin: 20px 0 32px;
        }

        .hero-content .btn-primary-custom {
            background: linear-gradient(135deg, #1a2a6c, #5b3cc4);
            color: #fff;
            padding: 14px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            transition: 0.3s;
            display: inline-block;
            box-shadow: 0 8px 30px rgba(91, 60, 196, 0.3);
        }
        .hero-content .btn-primary-custom:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 40px rgba(91, 60, 196, 0.4);
        }

        .hero-content .btn-outline-custom {
            background: transparent;
            color: #fff;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            border: 1.5px solid rgba(255,255,255,0.15);
            transition: 0.3s;
            display: inline-block;
            margin-left: 12px;
        }
        .hero-content .btn-outline-custom:hover {
            border-color: rgba(255,255,255,0.4);
            background: rgba(255,255,255,0.04);
        }

        .hero-content .tech-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }
        .hero-content .tech-badges span {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            padding: 6px 18px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 500;
            color: rgba(255,255,255,0.5);
        }
        .hero-content .tech-badges span i {
            margin-right: 6px;
            color: rgba(255,255,255,0.3);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .hero-content h1 { font-size: 3rem; }
        }
        @media (max-width: 768px) {
            .hero { padding: 100px 0 60px; }
            .hero-content h1 { font-size: 2.4rem; }
            .hero-content .brand .logo-text { font-size: 1.2rem; }
            .hero-content .btn-outline-custom { margin-left: 0; margin-top: 12px; display: inline-block; }
            .hero-bg .float-element { display: none; }
            .hero-bg .mini-chart { display: none; }
        }
        @media (max-width: 480px) {
            .hero-content h1 { font-size: 2rem; }
            .hero-content p { font-size: 0.95rem; }
            .hero-content .btn-primary-custom { padding: 12px 28px; font-size: 0.9rem; }
        }
    </style>
</head>
<body>

<!-- ===== HERO ===== -->
<section class="hero">

    <!-- ===== FOND AVEC IMAGES BUDGÉTAIRES ===== -->
    <div class="hero-bg">

        <!-- Lignes de tableau (grid) -->
        <div class="grid-lines"></div>

        <!-- Cercles lumineux -->
        <div class="glow g1"></div>
        <div class="glow g2"></div>
        <div class="glow g3"></div>

        <!-- Chiffres flottants (budgets, montants) -->
        <div class="float-element f1">€ 2.4M</div>
        <div class="float-element f2">📊 85%</div>
        <div class="float-element f3">📈 +12%</div>
        <div class="float-element f4">₣ 1.8M</div>

        <!-- Mini graphiques (barres) -->
        <div class="mini-chart mc1">
            <div class="bars">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
            <div class="label">Budget 2026</div>
        </div>

        <div class="mini-chart mc2">
            <div class="bars">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
            <div class="label">Réalisations</div>
        </div>

        <div class="mini-chart mc3">
            <div class="bars">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
            <div class="label">Écarts</div>
        </div>

    </div>

    <!-- ===== CONTENU ===== -->
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7">

                <div class="brand">
                    <span class="logo-icon">BM</span>
                    <span class="logo-text"><span>Budget</span> Management</span>
                </div>

                <h1>
                    Pilotage<br>
                    <span>budgétaire</span>
                </h1>

                <p>
                    Créez vos budgets, suivez vos réalisations et analysez vos écarts<br>
                    en temps réel avec une interface moderne et intuitive.
                </p>

                <div>
                    <a href="/budget-management/views/auth/login.php" class="btn-primary-custom">
                        <i class="fas fa-arrow-right me-2"></i>Commencer
                    </a>
                    <a href="#" class="btn-outline-custom" onclick="scrollToFeatures(event)">
                        <i class="fas fa-chevron-down me-2"></i>En savoir plus
                    </a>
                </div>

                <div class="tech-badges">
                    <span><i class="fab fa-php"></i> PHP 8</span>
                    <span><i class="fas fa-database"></i> MySQL</span>
                    <span><i class="fab fa-bootstrap"></i> Bootstrap 5</span>
                    <span><i class="fas fa-chart-line"></i> Chart.js</span>
                </div>

            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function scrollToFeatures(e) {
        e.preventDefault();
        document.getElementById('features').scrollIntoView({ behavior: 'smooth' });
    }
</script>
</body>
</html>