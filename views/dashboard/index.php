<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$user_nom = $_SESSION['user_nom'] ?? 'Utilisateur';
$user_role = $_SESSION['user_role'] ?? '';

$total_centres = $pdo->query("SELECT COUNT(*) as total FROM centres")->fetch()->total;
$total_budgets = $pdo->query("SELECT COUNT(*) as total FROM budgets")->fetch()->total;
$total_realisations = $pdo->query("SELECT COUNT(*) as total FROM realisations")->fetch()->total;

$stats = $pdo->query("SELECT statut, COUNT(*) as total FROM budgets GROUP BY statut")->fetchAll();
$statut_data = [];
foreach($stats as $s) {
    $statut_data[$s->statut] = $s->total;
}

$months = [];
$budget_data = [];
$reel_data = [];
for($i=5; $i>=0; $i--) {
    $m = date('m', strtotime("-$i months"));
    $y = date('Y', strtotime("-$i months"));
    $months[] = date('M', strtotime("-$i months"));
    $budget_total = $pdo->prepare("SELECT SUM(montant_prevu) as total FROM budgets WHERE mois = :mois AND annee = :annee");
    $budget_total->execute([':mois' => $m, ':annee' => $y]);
    $budget_data[] = $budget_total->fetch()->total ?? 0;
    $reel_total = $pdo->prepare("SELECT SUM(montant_reel) as total FROM realisations WHERE mois = :mois AND annee = :annee");
    $reel_total->execute([':mois' => $m, ':annee' => $y]);
    $reel_data[] = $reel_total->fetch()->total ?? 0;
}

$derniers_budgets = $pdo->query("
    SELECT b.*, c.nom as centre_nom
    FROM budgets b
    JOIN centres c ON b.centre_id = c.id
    ORDER BY b.date_creation DESC
    LIMIT 5
")->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<style>
    :root {
        --primary: #1a2a6c;
        --secondary: #5b3cc4;
        --accent: #2d9cdb;
        --bg: #f4f6fb;
        --text: #1a1a2e;
        --text-muted: #6b7a8f;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --border: #e8ecf4;
        --shadow: 0 4px 20px rgba(26, 42, 108, 0.08);
        --radius: 16px;
    }

    /* ===== FOND D'IMAGE ===== */
    .dashboard-wrapper {
        position: relative;
        min-height: 100vh;
        background: #0a1628;
        padding: 24px 32px;
        margin: -24px -32px;
        overflow: hidden;
    }

    .dashboard-wrapper::before {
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

    .dashboard-wrapper .glow {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.15;
        animation: pulseGlow 6s ease-in-out infinite alternate;
        z-index: 0;
    }
    .dashboard-wrapper .glow.g1 {
        width: 400px;
        height: 400px;
        background: #1a2a6c;
        top: -100px;
        right: -100px;
    }
    .dashboard-wrapper .glow.g2 {
        width: 300px;
        height: 300px;
        background: #5b3cc4;
        bottom: -50px;
        left: 10%;
        animation-delay: 2s;
    }
    .dashboard-wrapper .glow.g3 {
        width: 200px;
        height: 200px;
        background: #2d9cdb;
        top: 40%;
        right: 5%;
        animation-delay: 4s;
    }

    @keyframes pulseGlow {
        0% { transform: scale(1) translate(0, 0); opacity: 0.15; }
        100% { transform: scale(1.4) translate(-30px, 30px); opacity: 0.25; }
    }

    .dashboard-wrapper .float-element {
        position: absolute;
        color: rgba(255,255,255,0.04);
        font-weight: 900;
        font-size: 5rem;
        letter-spacing: -5px;
        animation: floatUp 15s ease-in-out infinite;
        pointer-events: none;
        z-index: 0;
    }
    .dashboard-wrapper .float-element.f1 { top: 10%; left: 5%; font-size: 7rem; animation-delay: 0s; }
    .dashboard-wrapper .float-element.f2 { bottom: 20%; right: 5%; font-size: 6rem; animation-delay: 3s; }
    .dashboard-wrapper .float-element.f3 { top: 50%; left: 15%; font-size: 4rem; animation-delay: 6s; opacity: 0.03; }

    @keyframes floatUp {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        25% { transform: translateY(-20px) rotate(2deg); }
        75% { transform: translateY(20px) rotate(-2deg); }
    }

    /* ===== CONTENU ===== */
    .dashboard-content {
        position: relative;
        z-index: 1;
    }

    /* ===== CARTES STATISTIQUES ===== */
    .stat-card {
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: var(--radius);
        padding: 20px 24px;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 4px 30px rgba(0,0,0,0.1);
    }
    .stat-card:hover {
        transform: translateY(-4px);
        border-color: rgba(255,255,255,0.15);
        box-shadow: 0 8px 40px rgba(0,0,0,0.15);
    }
    .stat-card .icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #fff;
        flex-shrink: 0;
    }
    .stat-card .icon.blue { background: linear-gradient(135deg, #1a2a6c, #2d9cdb); }
    .stat-card .icon.purple { background: linear-gradient(135deg, #5b3cc4, #8b5cf6); }
    .stat-card .icon.green { background: linear-gradient(135deg, #10b981, #34d399); }
    .stat-card .icon.orange { background: linear-gradient(135deg, #f59e0b, #fbbf24); }

    .stat-card .info h6 {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: rgba(255,255,255,0.5);
        font-weight: 600;
        margin: 0;
    }
    .stat-card .info h2 {
        font-size: 1.8rem;
        font-weight: 800;
        color: #fff;
        margin: 0;
        line-height: 1.2;
    }

    /* ===== DASHBOARD CARDS ===== */
    .dashboard-card {
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: 0 4px 30px rgba(0,0,0,0.1);
        height: 100%;
        transition: 0.3s;
    }
    .dashboard-card:hover {
        border-color: rgba(255,255,255,0.12);
    }
    .dashboard-card .card-head {
        padding: 16px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: rgba(255,255,255,0.03);
    }
    .dashboard-card .card-head h6 {
        font-size: 0.85rem;
        font-weight: 700;
        color: #fff;
        margin: 0;
    }
    .dashboard-card .card-head h6 i {
        color: rgba(255,255,255,0.3);
    }
    .dashboard-card .card-head .badge-light-custom {
        font-size: 0.6rem;
        font-weight: 500;
        padding: 4px 14px;
        border-radius: 20px;
        background: rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.4);
        border: 1px solid rgba(255,255,255,0.04);
    }
    .dashboard-card .card-body {
        padding: 20px;
    }

    /* ===== TABLEAU ===== */
    .table-custom {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }
    .table-custom thead th {
        text-align: left;
        font-weight: 600;
        color: rgba(255,255,255,0.4);
        text-transform: uppercase;
        font-size: 0.6rem;
        letter-spacing: 0.5px;
        padding: 10px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        background: rgba(255,255,255,0.02);
    }
    .table-custom tbody td {
        padding: 12px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.04);
        color: rgba(255,255,255,0.85);
        vertical-align: middle;
    }
    .table-custom tbody tr:hover {
        background: rgba(255,255,255,0.03);
    }
    .table-custom tbody tr:last-child td {
        border-bottom: none;
    }
    .table-custom tbody td strong {
        color: #fff;
    }
    .table-custom .text-muted-light {
        color: rgba(255,255,255,0.4);
    }

    .table-custom .btn-link-light {
        color: rgba(255,255,255,0.4);
        font-size: 0.75rem;
        font-weight: 600;
        transition: 0.2s;
        text-decoration: none;
    }
    .table-custom .btn-link-light:hover {
        color: #fff;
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
    .status-badge.brouillon { background: rgba(255,255,255,0.08); color: rgba(255,255,255,0.5); }
    .status-badge.soumis { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
    .status-badge.valide_controleur { background: rgba(45, 156, 219, 0.2); color: #60a5fa; }
    .status-badge.approuve_direction { background: rgba(16, 185, 129, 0.2); color: #34d399; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .dashboard-wrapper {
            padding: 16px;
            margin: 0;
        }
    }
    @media (max-width: 768px) {
        .stat-card { padding: 16px 18px; }
        .stat-card .info h2 { font-size: 1.4rem; }
        .dashboard-wrapper .float-element { display: none; }
        .dashboard-wrapper .glow { opacity: 0.08; }
    }
</style>

<!-- ===== WRAPPER AVEC FOND ===== -->
<div class="dashboard-wrapper">

    <!-- Éléments de fond -->
    <div class="glow g1"></div>
    <div class="glow g2"></div>
    <div class="glow g3"></div>
    <div class="float-element f1">€ 2.4M</div>
    <div class="float-element f2">📊 85%</div>
    <div class="float-element f3">📈 +12%</div>

    <!-- ===== CONTENU ===== -->
    <div class="dashboard-content">

        <div class="row g-4">

            <!-- Cartes statistiques -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="icon blue"><i class="fas fa-building"></i></div>
                    <div class="info">
                        <h6>Centres</h6>
                        <h2><?= $total_centres ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="icon purple"><i class="fas fa-coins"></i></div>
                    <div class="info">
                        <h6>Budgets</h6>
                        <h2><?= $total_budgets ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="info">
                        <h6>Réalisations</h6>
                        <h2><?= $total_realisations ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="icon orange"><i class="fas fa-check-double"></i></div>
                    <div class="info">
                        <h6>Validés / Approuvés</h6>
                        <h2><?= ($statut_data['approuve_direction'] ?? 0) + ($statut_data['valide_controleur'] ?? 0) ?></h2>
                    </div>
                </div>
            </div>

            <!-- Graphiques -->
            <div class="col-xl-8">
                <div class="dashboard-card">
                    <div class="card-head">
                        <h6><i class="fas fa-chart-line me-2"></i>Évolution Budget vs Réalisations</h6>
                        <span class="badge-light-custom">6 derniers mois</span>
                    </div>
                    <div class="card-body">
                        <canvas id="chartEvolution" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="dashboard-card">
                    <div class="card-head">
                        <h6><i class="fas fa-chart-pie me-2"></i>Statut des budgets</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="chartStatut" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Derniers budgets -->
            <div class="col-12">
                <div class="dashboard-card">
                    <div class="card-head">
                        <h6><i class="fas fa-list me-2"></i>Derniers budgets</h6>
                        <a href="/budget-management/views/budgets/liste.php" class="btn-link-light">Voir tout →</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Centre</th>
                                        <th>Nature</th>
                                        <th>Mois</th>
                                        <th>Année</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($derniers_budgets as $b): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($b->centre_nom) ?></strong></td>
                                        <td><?= htmlspecialchars($b->nature_charge) ?></td>
                                        <td><?= date('F', mktime(0,0,0,$b->mois,1)) ?></td>
                                        <td><?= $b->annee ?></td>
                                        <td><?= number_format($b->montant_prevu, 0, ',', ' ') ?> FCFA</td>
                                        <td>
                                            <span class="status-badge <?= $b->statut ?>">
                                                <?= str_replace('_', ' ', $b->statut) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if(count($derniers_budgets) == 0): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted-light py-3">
                                            Aucun budget enregistré.
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ===== Graphique Évolution =====
    const ctx1 = document.getElementById('chartEvolution').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: <?= json_encode($months) ?>,
            datasets: [{
                label: 'Budget prévu',
                data: <?= json_encode($budget_data) ?>,
                borderColor: '#8b7cf7',
                backgroundColor: 'rgba(139, 124, 247, 0.08)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#8b7cf7',
                borderWidth: 2.5
            }, {
                label: 'Réalisations',
                data: <?= json_encode($reel_data) ?>,
                borderColor: '#34d399',
                backgroundColor: 'rgba(52, 211, 153, 0.08)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#34d399',
                borderWidth: 2,
                borderDash: [6, 4]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: { size: 11, weight: '600' },
                        color: 'rgba(255,255,255,0.7)',
                        boxWidth: 14,
                        padding: 16
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            return ctx.dataset.label + ' : ' + ctx.parsed.y.toLocaleString('fr-FR') + ' FCFA';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(v) {
                            if (v >= 1000000) return (v / 1000000) + 'M';
                            if (v >= 1000) return (v / 1000) + 'k';
                            return v;
                        },
                        font: { size: 10 },
                        color: 'rgba(255,255,255,0.3)'
                    },
                    grid: { color: 'rgba(255,255,255,0.04)' }
                },
                x: {
                    ticks: { color: 'rgba(255,255,255,0.3)' },
                    grid: { display: false }
                }
            }
        }
    });

    // ===== Graphique Statut =====
    const ctx2 = document.getElementById('chartStatut').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Brouillon', 'Soumis', 'Validé', 'Approuvé'],
            datasets: [{
                data: [
                    <?= $statut_data['brouillon'] ?? 0 ?>,
                    <?= $statut_data['soumis'] ?? 0 ?>,
                    <?= $statut_data['valide_controleur'] ?? 0 ?>,
                    <?= $statut_data['approuve_direction'] ?? 0 ?>
                ],
                backgroundColor: ['rgba(255,255,255,0.12)', '#fbbf24', '#60a5fa', '#34d399'],
                borderColor: 'rgba(255,255,255,0.06)',
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { size: 11, weight: '500' },
                        color: 'rgba(255,255,255,0.6)',
                        padding: 14,
                        boxWidth: 12,
                        boxHeight: 12
                    }
                }
            },
            cutout: '70%'
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>