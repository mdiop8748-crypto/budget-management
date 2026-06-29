<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$user_role = $_SESSION['user_role'] ?? '';
$user_id = $_SESSION['user_id'] ?? 0;

if(!in_array($user_role, ['responsable', 'admin'])) {
    $_SESSION['message'] = "Accès interdit !";
    $_SESSION['message_type'] = 'danger';
    header('Location: /budget-management/views/dashboard/index.php');
    exit();
}

$centre = null;
if($user_role == 'responsable') {
    $stmt = $pdo->prepare("SELECT * FROM centres WHERE responsable_id = :id");
    $stmt->execute([':id' => $user_id]);
    $centre = $stmt->fetch();
    if(!$centre) {
        $_SESSION['message'] = "Vous n'êtes responsable d'aucun centre !";
        $_SESSION['message_type'] = 'warning';
        header('Location: /budget-management/views/dashboard/index.php');
        exit();
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $centre_id = $centre ? $centre->id : $_POST['centre_id'];
    $mois = $_POST['mois'];
    $annee = $_POST['annee'];
    $nature_charge = $_POST['nature_charge'];
    $montant_reel = $_POST['montant_reel'];
    $quantite_reelle = $_POST['quantite_reelle'] ?? null;
    $prix_unitaire_reel = $_POST['prix_unitaire_reel'] ?? null;
    
    $check = $pdo->prepare("SELECT id FROM realisations WHERE centre_id = :centre_id AND mois = :mois AND annee = :annee AND nature_charge = :nature");
    $check->execute([
        ':centre_id' => $centre_id,
        ':mois' => $mois,
        ':annee' => $annee,
        ':nature' => $nature_charge
    ]);
    
    if($check->fetch()) {
        $sql = "UPDATE realisations SET montant_reel = :montant, quantite_reelle = :qte, prix_unitaire_reel = :prix 
                WHERE centre_id = :centre_id AND mois = :mois AND annee = :annee AND nature_charge = :nature";
    } else {
        $sql = "INSERT INTO realisations (centre_id, mois, annee, nature_charge, montant_reel, quantite_reelle, prix_unitaire_reel) 
                VALUES (:centre_id, :mois, :annee, :nature, :montant, :qte, :prix)";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':centre_id' => $centre_id,
        ':mois' => $mois,
        ':annee' => $annee,
        ':nature' => $nature_charge,
        ':montant' => $montant_reel,
        ':qte' => $quantite_reelle,
        ':prix' => $prix_unitaire_reel
    ]);
    
    $_SESSION['message'] = "Réalisation enregistrée avec succès !";
    $_SESSION['message_type'] = 'success';
    header('Location: saisie.php');
    exit();
}

if($user_role == 'responsable' && $centre) {
    $realisations = $pdo->prepare("SELECT * FROM realisations WHERE centre_id = :id ORDER BY annee DESC, mois DESC");
    $realisations->execute([':id' => $centre->id]);
    $realisations = $realisations->fetchAll();
} else {
    $realisations = $pdo->query("SELECT r.*, c.nom as centre_nom FROM realisations r JOIN centres c ON r.centre_id = c.id ORDER BY r.annee DESC, r.mois DESC")->fetchAll();
}

$centres = [];
if($user_role == 'admin') {
    $centres = $pdo->query("SELECT id, nom FROM centres")->fetchAll();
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
    .form-label-glass {
        color: rgba(255,255,255,0.6);
        font-weight: 600;
        font-size: 0.8rem;
        margin-bottom: 4px;
    }
    .btn-glass-success {
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(16, 185, 129, 0.15);
        color: #34d399;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-glass-success:hover {
        background: rgba(16, 185, 129, 0.25);
        color: #34d399;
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
</style>

<div class="row">
    <div class="col-md-6">
        <div class="card-glass">
            <div class="card-header-custom">
                <h5><i class="fas fa-pen"></i> Saisie des réalisations</h5>
            </div>
            <div class="card-body" style="padding:20px;">
                <form method="POST">
                    <?php if($user_role == 'admin'): ?>
                    <div class="mb-3">
                        <label class="form-label-glass">Centre</label>
                        <select name="centre_id" class="form-control-glass">
                            <option value="">-- Choisir --</option>
                            <?php foreach($centres as $c): ?>
                                <option value="<?= $c->id ?>"><?= htmlspecialchars($c->nom) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label-glass">Mois</label>
                            <select name="mois" class="form-control-glass">
                                <?php for($m=1; $m<=12; $m++): ?>
                                    <option value="<?= $m ?>"><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label-glass">Année</label>
                            <select name="annee" class="form-control-glass">
                                <?php for($a=2024; $a<=2027; $a++): ?>
                                    <option value="<?= $a ?>" <?= ($a == date('Y')) ? 'selected' : '' ?>><?= $a ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-glass">Nature de la charge</label>
                        <input type="text" name="nature_charge" class="form-control-glass" placeholder="Ex: Salaires, Marketing" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-glass">Montant réel (FCFA)</label>
                        <input type="number" name="montant_reel" class="form-control-glass" step="0.01" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label-glass">Quantité réelle</label>
                            <input type="number" name="quantite_reelle" class="form-control-glass">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label-glass">Prix unitaire réel</label>
                            <input type="number" name="prix_unitaire_reel" class="form-control-glass" step="0.01">
                        </div>
                    </div>
                    <button type="submit" class="btn-glass-success w-100">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-glass">
            <div class="card-header-custom">
                <h5><i class="fas fa-history"></i> Historique des réalisations</h5>
            </div>
            <div class="card-body" style="padding:20px;">
                <div class="table-responsive" style="max-height:400px; overflow-y:auto;">
                    <table class="table-glass">
                        <thead>
                            <tr>
                                <?php if($user_role == 'admin'): ?>
                                    <th>Centre</th>
                                <?php endif; ?>
                                <th>Mois</th>
                                <th>Année</th>
                                <th>Nature</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($realisations as $r): ?>
                            <tr>
                                <?php if($user_role == 'admin'): ?>
                                    <td><?= htmlspecialchars($r->centre_nom) ?></td>
                                <?php endif; ?>
                                <td><?= date('F', mktime(0,0,0,$r->mois,1)) ?></td>
                                <td><?= $r->annee ?></td>
                                <td><?= htmlspecialchars($r->nature_charge) ?></td>
                                <td><?= number_format($r->montant_reel, 0, ',', ' ') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>