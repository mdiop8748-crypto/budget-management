<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$user_role = $_SESSION['user_role'] ?? '';
$user_id = $_SESSION['user_id'] ?? 0;

if($user_role != 'admin') {
    $_SESSION['message'] = "Accès interdit !";
    $_SESSION['message_type'] = 'danger';
    header('Location: /budget-management/views/dashboard/index.php');
    exit();
}

// --- AJOUT ---
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'ajouter') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $responsable_id = $_POST['responsable_id'] ?: null;
    
    $sql = "INSERT INTO centres (nom, description, responsable_id) VALUES (:nom, :desc, :resp)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nom' => $nom, ':desc' => $description, ':resp' => $responsable_id]);
    audit_log($user_id, "Ajout du centre '$nom'", "centres");
    $_SESSION['message'] = "Centre ajouté avec succès !";
    $_SESSION['message_type'] = 'success';
    header('Location: gestion.php');
    exit();
}

// --- MODIFICATION ---
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'modifier') {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $responsable_id = $_POST['responsable_id'] ?: null;
    
    $sql = "UPDATE centres SET nom = :nom, description = :desc, responsable_id = :resp WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':nom' => $nom, ':desc' => $description, ':resp' => $responsable_id, ':id' => $id]);
    audit_log($user_id, "Modification du centre ID $id", "centres");
    $_SESSION['message'] = "Centre modifié avec succès !";
    $_SESSION['message_type'] = 'success';
    header('Location: gestion.php');
    exit();
}

// --- SUPPRESSION ---
if(isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM centres WHERE id = :id");
    $stmt->execute([':id' => $id]);
    audit_log($user_id, "Suppression du centre ID $id", "centres");
    $_SESSION['message'] = "Centre supprimé !";
    $_SESSION['message_type'] = 'warning';
    header('Location: gestion.php');
    exit();
}

// --- RÉCUPÉRATION ---
$centres = $pdo->query("
    SELECT c.*, u.nom as responsable_nom 
    FROM centres c 
    LEFT JOIN utilisateurs u ON c.responsable_id = u.id 
    ORDER BY c.nom
")->fetchAll();

$responsables = $pdo->query("SELECT id, nom FROM utilisateurs WHERE role = 'responsable'")->fetchAll();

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
    .btn-glass-primary {
        background: linear-gradient(135deg, #1a2a6c, #5b3cc4);
        border: none;
        color: #fff;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: 0.3s;
        width: 100%;
    }
    .btn-glass-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(91, 60, 196, 0.25);
        color: #fff;
    }
    .btn-glass-warning {
        background: rgba(245, 158, 11, 0.15);
        border: 1px solid rgba(245, 158, 11, 0.15);
        color: #fbbf24;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.7rem;
        transition: 0.3s;
    }
    .btn-glass-warning:hover {
        background: rgba(245, 158, 11, 0.25);
        color: #fbbf24;
    }
    .btn-glass-danger {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.15);
        color: #f87171;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.7rem;
        transition: 0.3s;
    }
    .btn-glass-danger:hover {
        background: rgba(239, 68, 68, 0.25);
        color: #f87171;
    }
    .btn-glass {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.7);
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.7rem;
        transition: 0.3s;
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
    .modal-content-glass {
        background: #1a1a2e;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 16px;
        backdrop-filter: blur(20px);
    }
    .modal-header-glass {
        border-bottom: 1px solid rgba(255,255,255,0.06);
        color: #fff;
    }
    .modal-header-glass .btn-close {
        filter: invert(1) brightness(0.5);
    }
</style>

<div class="row">
    <div class="col-md-4">
        <div class="card-glass">
            <div class="card-header-custom">
                <h5><i class="fas fa-plus-circle"></i> Nouveau Centre</h5>
            </div>
            <div class="card-body" style="padding:20px;">
                <form method="POST">
                    <input type="hidden" name="action" value="ajouter">
                    <div class="mb-3">
                        <label class="form-label-glass">Nom du Centre</label>
                        <input type="text" name="nom" class="form-control-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-glass">Description</label>
                        <textarea name="description" class="form-control-glass" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-glass">Responsable</label>
                        <select name="responsable_id" class="form-control-glass">
                            <option value="">-- Aucun --</option>
                            <?php foreach($responsables as $r): ?>
                                <option value="<?= $r->id ?>"><?= htmlspecialchars($r->nom) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn-glass-primary">Créer</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card-glass">
            <div class="card-header-custom">
                <h5><i class="fas fa-list"></i> Liste des Centres</h5>
            </div>
            <div class="card-body" style="padding:20px;">
                <div class="table-responsive">
                    <table class="table-glass">
                        <thead>
                            <tr><th>#</th><th>Nom</th><th>Responsable</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($centres as $c): ?>
                            <tr>
                                <td><?= $c->id ?></td>
                                <td><strong><?= htmlspecialchars($c->nom) ?></strong></td>
                                <td><?= $c->responsable_nom ?? 'Non assigné' ?></td>
                                <td>
                                    <button class="btn-glass-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $c->id ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?supprimer=<?= $c->id ?>" class="btn-glass-danger" onclick="return confirm('Supprimer ?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- MODAL MODIFICATION -->
                            <div class="modal fade" id="editModal<?= $c->id ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content modal-content-glass">
                                        <form method="POST">
                                            <div class="modal-header modal-header-glass">
                                                <h5 class="modal-title text-white">Modifier le centre</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body" style="color:rgba(255,255,255,0.8);">
                                                <input type="hidden" name="action" value="modifier">
                                                <input type="hidden" name="id" value="<?= $c->id ?>">
                                                <div class="mb-3">
                                                    <label class="form-label-glass">Nom</label>
                                                    <input type="text" name="nom" class="form-control-glass" value="<?= htmlspecialchars($c->nom) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label-glass">Description</label>
                                                    <textarea name="description" class="form-control-glass" rows="2"><?= htmlspecialchars($c->description) ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label-glass">Responsable</label>
                                                    <select name="responsable_id" class="form-control-glass">
                                                        <option value="">-- Aucun --</option>
                                                        <?php foreach($responsables as $r): ?>
                                                            <option value="<?= $r->id ?>" <?= ($c->responsable_id == $r->id) ? 'selected' : '' ?>>
                                                                <?= htmlspecialchars($r->nom) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.06);">
                                                <button type="button" class="btn-glass" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn-glass-primary">Enregistrer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>