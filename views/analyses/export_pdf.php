<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

// Vérifier l'accès
$user_role = $_SESSION['user_role'] ?? '';
if(!in_array($user_role, ['admin', 'controleur', 'direction'])) {
    exit('Accès interdit !');
}

// Récupération des paramètres
$mois = isset($_GET['mois']) ? (int)$_GET['mois'] : (int)date('m');
$annee = isset($_GET['annee']) ? (int)$_GET['annee'] : (int)date('Y');
$centre_id = isset($_GET['centre_id']) && $_GET['centre_id'] != '' ? (int)$_GET['centre_id'] : null;

// Requête
$sql = "SELECT 
            b.centre_id, 
            c.nom as centre_nom,
            b.nature_charge,
            b.montant_prevu,
            r.montant_reel,
            (r.montant_reel - b.montant_prevu) as ecart_valeur
        FROM budgets b
        JOIN centres c ON b.centre_id = c.id
        LEFT JOIN realisations r ON b.centre_id = r.centre_id AND b.mois = r.mois AND b.annee = r.annee AND b.nature_charge = r.nature_charge
        WHERE b.mois = :mois AND b.annee = :annee";

$params = [':mois' => $mois, ':annee' => $annee];
if($centre_id) {
    $sql .= " AND b.centre_id = :centre_id";
    $params[':centre_id'] = $centre_id;
}
$sql .= " ORDER BY c.nom, b.nature_charge";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$analyses = $stmt->fetchAll();

// Calcul des totaux
$total_prev = 0;
$total_reel = 0;
foreach($analyses as $a) {
    $total_prev += $a->montant_prevu;
    $total_reel += $a->montant_reel ?? 0;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapport d'analyse des écarts</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; }
        h1 { color: #2c3e50; text-align: center; }
        .info { background-color: #ecf0f1; padding: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #2c3e50; color: white; padding: 10px; text-align: center; }
        td { padding: 8px; border: 1px solid #bdc3c7; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total { background-color: #f8f9fa; font-weight: bold; }
        .footer { text-align: center; font-size: 10px; color: #7f8c8d; margin-top: 30px; }
        .btn-print { 
            display: block; 
            width: 200px; 
            margin: 20px auto; 
            padding: 10px; 
            background: #2c3e50; 
            color: white; 
            text-align: center; 
            text-decoration: none; 
            border-radius: 5px; 
        }
        .btn-print:hover { background: #1a252f; }
    </style>
</head>
<body>

<a href="#" class="btn-print" onclick="window.print();return false;">🖨️ Imprimer / PDF</a>

<h1>📊 Rapport d'Analyse des Écarts</h1>
<p style="text-align: center;">
    Mois : <strong><?= date('F', mktime(0,0,0,$mois,1)) ?> <?= $annee ?></strong>
</p>

<div class="info">
    <strong>Période :</strong> <?= date('F', mktime(0,0,0,$mois,1)) ?> <?= $annee ?><br>
    <strong>Généré le :</strong> <?= date('d/m/Y H:i:s') ?><br>
    <strong>Utilisateur :</strong> <?= htmlspecialchars($_SESSION['user_nom']) ?>
</div>

<table>
    <thead>
        <tr>
            <th>Centre</th>
            <th>Nature</th>
            <th>Prévu (FCFA)</th>
            <th>Réel (FCFA)</th>
            <th>Écart (FCFA)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($analyses as $a): ?>
        <tr>
            <td><?= htmlspecialchars($a->centre_nom) ?></td>
            <td><?= htmlspecialchars($a->nature_charge) ?></td>
            <td class="text-right"><?= number_format($a->montant_prevu, 0, ',', ' ') ?></td>
            <td class="text-right"><?= $a->montant_reel !== null ? number_format($a->montant_reel, 0, ',', ' ') : '-' ?></td>
            <td class="text-right">
                <?php if($a->ecart_valeur !== null): ?>
                    <?= number_format($a->ecart_valeur, 0, ',', ' ') ?>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <tr class="total">
            <td colspan="2" class="text-center"><strong>TOTAL</strong></td>
            <td class="text-right"><strong><?= number_format($total_prev, 0, ',', ' ') ?></strong></td>
            <td class="text-right"><strong><?= number_format($total_reel, 0, ',', ' ') ?></strong></td>
            <td class="text-right"><strong><?= number_format($total_reel - $total_prev, 0, ',', ' ') ?></strong></td>
        </tr>
    </tbody>
</table>

<div class="footer">
    Document généré automatiquement par Pilotage Budgétaire - budget-management<br>
    <?= date('d/m/Y H:i:s') ?>
</div>

</body>
</html>
