<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$user_role = $_SESSION['user_role'] ?? '';
$user_id = $_SESSION['user_id'] ?? 0;

// Vérifier que l'utilisateur est responsable ou admin
if(!in_array($user_role, ['responsable', 'admin', 'controleur'])) {
    $_SESSION['message'] = "Accès interdit !";
    $_SESSION['message_type'] = 'danger';
    header('Location: /budget-management/views/dashboard/index.php');
    exit();
}

// Récupérer les centres
$centres = $pdo->query("SELECT id, nom FROM centres ORDER BY nom")->fetchAll();

// Si responsable, récupérer son centre
$centre_assigne = null;
if($user_role == 'responsable') {
    $stmt = $pdo->prepare("SELECT id FROM centres WHERE responsable_id = :id");
    $stmt->execute([':id' => $user_id]);
    $centre_assigne = $stmt->fetch();
}

// --- TRAITEMENT ---
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $centre_id = $_POST['centre_id'];
    $mois = $_POST['mois'];
    $annee = $_POST['annee'];
    $nature_charge = $_POST['nature_charge'];
    $montant_prevu = $_POST['montant_prevu'];
    
    // Vérifier doublon
    $check = $pdo->prepare("SELECT id FROM budgets WHERE centre_id = :centre_id AND mois = :mois AND annee = :annee AND nature_charge = :nature");
    $check->execute([
        ':centre_id' => $centre_id,
        ':mois' => $mois,
        ':annee' => $annee,
        ':nature' => $nature_charge
    ]);
    
    if($check->fetch()) {
        $_SESSION['message'] = "Un budget existe déjà !";
        $_SESSION['message_type'] = 'danger';
    } else {
        $sql = "INSERT INTO budgets (centre_id, mois, annee, nature_charge, montant_prevu, statut) 
                VALUES (:centre_id, :mois, :annee, :nature, :montant, 'brouillon')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':centre_id' => $centre_id,
            ':mois' => $mois,
            ':annee' => $annee,
            ':nature' => $nature_charge,
            ':montant' => $montant_prevu
        ]);
        audit_log($user_id, "Ajout du budget $nature_charge ($mois/$annee)", "budgets");
        $_SESSION['message'] = "Budget ajouté avec succès !";
        $_SESSION['message_type'] = 'success';
        header('Location: liste.php');
        exit();
    }
}

require_once __DIR__ . '/../layout/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5><i class="fas fa-plus-circle"></i> Nouveau Budget</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Centre</label>
                            <select name="centre_id" class="form-control" required>
                                <option value="">-- Choisir --</option>
                                <?php foreach($centres as $c): ?>
                                    <?php if($user_role == 'responsable' && $centre_assigne): ?>
                                        <?php if($c->id == $centre_assigne->id): ?>
                                            <option value="<?= $c->id ?>" selected><?= htmlspecialchars($c->nom) ?></option>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <option value="<?= $c->id ?>"><?= htmlspecialchars($c->nom) ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nature de la charge</label>
                            <input type="text" name="nature_charge" class="form-control" placeholder="Ex: Salaires" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mois</label>
                            <select name="mois" class="form-control" required>
                                <?php for($m=1; $m<=12; $m++): ?>
                                    <option value="<?= $m ?>" <?= ($m == date('m')) ? 'selected' : '' ?>>
                                        <?= date('F', mktime(0,0,0,$m,1)) ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Année</label>
                            <select name="annee" class="form-control" required>
                                <?php for($a=2024; $a<=2027; $a++): ?>
                                    <option value="<?= $a ?>" <?= ($a == date('Y')) ? 'selected' : '' ?>><?= $a ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Montant prévu (FCFA)</label>
                            <input type="number" name="montant_prevu" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                        <a href="liste.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
