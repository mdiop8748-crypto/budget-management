<?php
require_once __DIR__ . '/../layout/header.php';

// Vérifier les permissions
if(!in_array($user_role, ['responsable', 'admin'])) {
    $_SESSION['message'] = "Accès interdit !";
    $_SESSION['message_type'] = 'danger';
    header('Location: /budget-management/views/dashboard/index.php');
    exit();
}

// Récupérer l'ID du budget à modifier
$id = isset($_GET['id']) ? $_GET['id'] : null;
if(!$id) {
    header('Location: liste.php');
    exit();
}

// Récupérer les données du budget
$stmt = $pdo->prepare("SELECT * FROM budgets WHERE id = :id");
$stmt->execute([':id' => $id]);
$budget = $stmt->fetch();

if(!$budget) {
    $_SESSION['message'] = "Budget non trouvé !";
    $_SESSION['message_type'] = 'danger';
    header('Location: liste.php');
    exit();
}

// Vérifier que le budget est en brouillon (modifiable)
if($budget->statut != 'brouillon' && $user_role != 'admin') {
    $_SESSION['message'] = "Seuls les budgets en brouillon peuvent être modifiés !";
    $_SESSION['message_type'] = 'danger';
    header('Location: liste.php');
    exit();
}

// Récupérer les centres
$centres = $pdo->query("SELECT id, nom FROM centres ORDER BY nom")->fetchAll();

// --- TRAITEMENT DU FORMULAIRE ---
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $centre_id = $_POST['centre_id'];
    $mois = $_POST['mois'];
    $annee = $_POST['annee'];
    $nature_charge = $_POST['nature_charge'];
    $montant_prevu = $_POST['montant_prevu'];
    
    $sql = "UPDATE budgets SET 
            centre_id = :centre_id,
            mois = :mois,
            annee = :annee,
            nature_charge = :nature,
            montant_prevu = :montant
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':centre_id' => $centre_id,
        ':mois' => $mois,
        ':annee' => $annee,
        ':nature' => $nature_charge,
        ':montant' => $montant_prevu,
        ':id' => $id
    ]);
    audit_log($_SESSION['user_id'], "Modification du budget ID $id", "budgets");
    $_SESSION['message'] = "Budget modifié avec succès !";
    $_SESSION['message_type'] = 'success';
    header('Location: liste.php');
    exit();
}
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h5><i class="fas fa-edit"></i> Modifier le Budget</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <!-- Centre -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Centre de responsabilité</label>
                            <select name="centre_id" class="form-control" required>
                                <option value="">-- Choisir un centre --</option>
                                <?php foreach($centres as $c): ?>
                                    <option value="<?= $c->id ?>" <?= ($c->id == $budget->centre_id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c->nom) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Nature de la charge -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nature de la charge</label>
                            <input type="text" name="nature_charge" class="form-control" value="<?= htmlspecialchars($budget->nature_charge) ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Mois -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mois</label>
                            <select name="mois" class="form-control" required>
                                <?php for($m=1; $m<=12; $m++): ?>
                                    <option value="<?= $m ?>" <?= ($m == $budget->mois) ? 'selected' : '' ?>>
                                        <?= date('F', mktime(0,0,0,$m,1)) ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <!-- Année -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Année</label>
                            <select name="annee" class="form-control" required>
                                <?php for($a=2024; $a<=2027; $a++): ?>
                                    <option value="<?= $a ?>" <?= ($a == $budget->annee) ? 'selected' : '' ?>>
                                        <?= $a ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <!-- Montant -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Montant prévu (FCFA)</label>
                            <input type="number" name="montant_prevu" class="form-control" step="0.01" value="<?= $budget->montant_prevu ?>" required>
                        </div>
                    </div>
                    
                    <!-- Statut (affichage seulement) -->
                    <div class="alert alert-info">
                        <strong>Statut actuel :</strong> 
                        <span class="badge bg-<?= ($budget->statut == 'approuve_direction') ? 'success' : (($budget->statut == 'valide_controleur') ? 'info' : (($budget->statut == 'soumis') ? 'warning' : 'secondary')) ?>">
                            <?= str_replace('_', ' ', $budget->statut) ?>
                        </span>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="liste.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
