<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$user_role = $_SESSION['user_role'] ?? '';

if(!in_array($user_role, ['admin', 'controleur', 'direction'])) {
    $_SESSION['message'] = "Accès interdit !";
    $_SESSION['message_type'] = 'danger';
    header('Location: /budget-management/views/dashboard/index.php');
    exit();
}

$mois = isset($_GET['mois']) ? (int)$_GET['mois'] : (int)date('m');
$annee = isset($_GET['annee']) ? (int)$_GET['annee'] : (int)date('Y');
$centre_id = isset($_GET['centre_id']) && $_GET['centre_id'] != '' ? (int)$_GET['centre_id'] : null;

// Requête : on exclut les budgets rejetés
$sql = "SELECT 
            b.centre_id, 
            c.nom as centre_nom,
            b.nature_charge,
            b.montant_prevu,
            r.montant_reel,
            (r.montant_reel - b.montant_prevu) as ecart_valeur,
            CASE 
                WHEN b.montant_prevu > 0 THEN ((r.montant_reel - b.montant_prevu) / b.montant_prevu) * 100 
                ELSE NULL 
            END as ecart_pourcentage
        FROM budgets b
        JOIN centres c ON b.centre_id = c.id
        LEFT JOIN realisations r ON b.centre_id = r.centre_id AND b.mois = r.mois AND b.annee = r.annee AND b.nature_charge = r.nature_charge
        WHERE b.mois = :mois AND b.annee = :annee
        AND b.statut NOT IN ('rejete_controleur', 'rejete_direction')";

$params = [':mois' => $mois, ':annee' => $annee];
if($centre_id) {
    $sql .= " AND b.centre_id = :centre_id";
    $params[':centre_id'] = $centre_id;
}
$sql .= " ORDER BY c.nom, b.nature_charge";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$analyses = $stmt->fetchAll();

$centres = $pdo->query("SELECT id, nom FROM centres")->fetchAll();

$labels = [];
$ecartsData = [];
foreach($analyses as $a) {
    if($a->ecart_valeur !== null) {
        $labels[] = $a->centre_nom . " - " . $a->nature_charge;
        $ecartsData[] = (float)$a->ecart_valeur;
    }
}

$total_prev = 0;
$total_reel = 0;
foreach($analyses as $a) {
    $total_prev += $a->montant_prevu;
    $total_reel += $a->montant_reel ?? 0;
}

require_once __DIR__ . '/../layout/header.php';
?>

<style>
    .card-header-custom {
        background: rgba(255,255,255,0.03);
        border-bottom: 1px solid rgba(255,255,255,0.06);
        padding: 16px 20px;
    }
    .card-header-custom h5 {
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        margin: 0;
    }
    .card-header-custom h5 i {
        color: rgba(255,255,255,0.3);
        margin-right: 10px;
    }
    .form-control-glass {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 10px;
        padding: 10px 14px;
        color: #fff;
        transition: 0.3s;
    }
    .form-control-glass:focus {
        background: rgba(255,255,255,0.06);
        border-color: rgba(255,255,255,0.15);
        box-shadow: 0 0 0 4px rgba(255,255,255,0.02);
        color: #fff;
    }
    .form-control-glass option { background: #1a1a2e; color: #fff; }
    .btn-glass-primary {
        background: linear-gradient(135deg, #1a2a6c, #5b3cc4);
        border: none;
        color: #fff;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-glass-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(91, 60, 196, 0.25);
        color: #fff;
    }
    .btn-glass {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.7);
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    .btn-glass:hover {
        background: rgba(255,255,255,0.1);
        color: #fff;
    }
    .btn-glass-danger {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.15);
        color: #f87171;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        width: 100%;
    }
    .btn-glass-danger:hover {
        background: rgba(239, 68, 68, 0.25);
        color: #f87171;
    }
    .btn-glass-success {
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(16, 185, 129, 0.15);
        color: #34d399;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        width: 100%;
        margin-top: 8px;
    }
    .btn-glass-success:hover {
        background: rgba(16, 185, 129, 0.25);
        color: #34d399;
    }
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
        padding: 10px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
        color: rgba(255,255,255,0.8);
        vertical-align: middle;
    }
    .table-glass tbody tr:hover { background: rgba(255,255,255,0.02); }
    .table-glass tbody tr:last-child td { border-bottom: none; }
    .text-danger-custom { color: #f87171; font-weight: 600; }
    .text-success-custom { color: #34d399; font-weight: 600; }
    .alert-glass {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px;
        color: rgba(255,255,255,0.8);
        padding: 14px 18px;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card-glass">
            <div class="card-header-custom">
                <h5><i class="fas fa-chart-bar"></i> Analyse des Écarts - <?php echo date('F', mktime(0,0,0,$mois,1)); ?> <?php echo $annee; ?></h5>
            </div>
            <div class="card-body" style="padding:20px;">
                <!-- FILTRES -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <select name="mois" class="form-control-glass">
                            <?php for($m=1; $m<=12; $m++): ?>
                                <option value="<?php echo $m; ?>" <?php echo ($mois == $m) ? 'selected' : ''; ?>><?php echo date('F', mktime(0,0,0,$m,1)); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="annee" class="form-control-glass">
                            <?php for($a=2024; $a<=2027; $a++): ?>
                                <option value="<?php echo $a; ?>" <?php echo ($annee == $a) ? 'selected' : ''; ?>><?php echo $a; ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="centre_id" class="form-control-glass">
                            <option value="">-- Tous les centres --</option>
                            <?php foreach($centres as $c): ?>
                                <option value="<?php echo $c->id; ?>" <?php echo ($centre_id == $c->id) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c->nom); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn-glass-primary"><i class="fas fa-sync"></i> Analyser</button>
                        <a href="ecarts.php" class="btn-glass">Réinitialiser</a>
                    </div>
                </form>

                <!-- GRAPHIQUE + EXPORT -->
                <div class="row">
                    <div class="col-md-8">
                        <canvas id="ecartsChart"></canvas>
                    </div>
                    <div class="col-md-4">
                        <div class="alert-glass">
                            <strong style="color:#fff;">Légende :</strong><br>
                            <span style="color:#34d399;">●</span> Écart favorable (Réel < Prévu)<br>
                            <span style="color:#f87171;">●</span> Écart défavorable (Réel > Prévu)
                        </div>
                        <div class="alert-glass" style="margin-top:12px;">
                            <strong style="color:#fff;">Totaux :</strong><br>
                            Prévu : <strong style="color:#fff;"><?php echo number_format($total_prev, 0, ',', ' '); ?> FCFA</strong><br>
                            Réel : <strong style="color:#fff;"><?php echo number_format($total_reel, 0, ',', ' '); ?> FCFA</strong><br>
                            Écart : <strong class="<?php echo ($total_reel - $total_prev) > 0 ? 'text-danger-custom' : 'text-success-custom'; ?>">
                                <?php echo number_format($total_reel - $total_prev, 0, ',', ' '); ?> FCFA
                            </strong>
                        </div>
                        <a href="export_pdf.php?mois=<?php echo $mois; ?>&annee=<?php echo $annee; ?>&centre_id=<?php echo $centre_id; ?>" class="btn-glass-danger">
                            <i class="fas fa-file-pdf"></i> Exporter en PDF
                        </a>
                        <a href="export_csv.php?mois=<?php echo $mois; ?>&annee=<?php echo $annee; ?>&centre_id=<?php echo $centre_id; ?>" class="btn-glass-success">
                            <i class="fas fa-file-excel"></i> Exporter en CSV
                        </a>
                    </div>
                </div>

                <!-- TABLEAU -->
                <div class="table-responsive mt-4">
                    <table class="table-glass">
                        <thead>
                            <tr>
                                <th>Centre</th>
                                <th>Nature</th>
                                <th>Prévu (FCFA)</th>
                                <th>Réel (FCFA)</th>
                                <th>Écart (FCFA)</th>
                                <th>Écart %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($analyses as $a): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($a->centre_nom); ?></td>
                                <td><?php echo htmlspecialchars($a->nature_charge); ?></td>
                                <td><?php echo number_format($a->montant_prevu, 0, ',', ' '); ?></td>
                                <td><?php echo $a->montant_reel ? number_format($a->montant_reel, 0, ',', ' ') : '-'; ?></td>
                                <td class="<?php echo ($a->ecart_valeur > 0) ? 'text-danger-custom' : (($a->ecart_valeur < 0) ? 'text-success-custom' : ''); ?>">
                                    <?php echo $a->ecart_valeur !== null ? number_format($a->ecart_valeur, 0, ',', ' ') : '-'; ?>
                                </td>
                                <td><?php echo $a->ecart_pourcentage !== null ? number_format($a->ecart_pourcentage, 1) . '%' : '-'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($analyses) > 0): ?>
                            <tr style="border-top:2px solid rgba(255,255,255,0.08);">
                                <td colspan="2"><strong style="color:#fff;">TOTAL</strong></td>
                                <td><strong style="color:#fff;"><?php echo number_format($total_prev, 0, ',', ' '); ?></strong></td>
                                <td><strong style="color:#fff;"><?php echo number_format($total_reel, 0, ',', ' '); ?></strong></td>
                                <td class="<?php echo ($total_reel - $total_prev) > 0 ? 'text-danger-custom' : 'text-success-custom'; ?>">
                                    <strong><?php echo number_format($total_reel - $total_prev, 0, ',', ' '); ?></strong>
                                </td>
                                <td></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('ecartsChart').getContext('2d');
    const labels = <?php echo json_encode($labels); ?>;
    const data = <?php echo json_encode($ecartsData); ?>;
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Écart (Réel - Prévu)',
                data: data,
                backgroundColor: data.map(v => v > 0 ? 'rgba(248, 113, 113, 0.6)' : 'rgba(52, 211, 153, 0.6)'),
                borderColor: data.map(v => v > 0 ? '#f87171' : '#34d399'),
                borderWidth: 2,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'Écarts par nature de charge',
                    color: 'rgba(255,255,255,0.6)'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('fr-FR') + ' FCFA';
                        },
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
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>