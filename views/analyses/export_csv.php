<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$user_role = $_SESSION['user_role'] ?? '';
if(!in_array($user_role, ['admin', 'controleur', 'direction'])) {
    die('Accès interdit !');
}

$mois = isset($_GET['mois']) ? (int)$_GET['mois'] : (int)date('m');
$annee = isset($_GET['annee']) ? (int)$_GET['annee'] : (int)date('Y');
$centre_id = isset($_GET['centre_id']) && $_GET['centre_id'] != '' ? (int)$_GET['centre_id'] : null;

try {
    $sql = "SELECT 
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
} catch(Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

$total_prev = 0;
$total_reel = 0;
foreach($analyses as $a) {
    $total_prev += $a->montant_prevu;
    $total_reel += $a->montant_reel ?? 0;
}

ob_end_clean();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="analyse_ecarts_' . date('Y-m-d') . '.csv"');
header('Pragma: public');
header('Cache-Control: max-age=0');

$output = fopen('php://output', 'w');

fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, ['Centre', 'Nature', 'Prévu (FCFA)', 'Réel (FCFA)', 'Écart (FCFA)']);

foreach($analyses as $a) {
    fputcsv($output, [
        $a->centre_nom,
        $a->nature_charge,
        number_format($a->montant_prevu, 0, ',', ' '),
        $a->montant_reel !== null ? number_format($a->montant_reel, 0, ',', ' ') : '0',
        $a->ecart_valeur !== null ? number_format($a->ecart_valeur, 0, ',', ' ') : '0'
    ]);
}

fputcsv($output, ['TOTAL', '', number_format($total_prev, 0, ',', ' '), number_format($total_reel, 0, ',', ' '), number_format($total_reel - $total_prev, 0, ',', ' ')]);

fclose($output);
exit();
?>
