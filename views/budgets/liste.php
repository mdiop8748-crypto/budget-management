<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$user_role = $_SESSION['user_role'] ?? '';
$user_id = $_SESSION['user_id'] ?? 0;

// --- TRAITEMENT STATUT ---
if(isset($_GET['statut']) && isset($_GET['id'])) {
    $new_statut = $_GET['statut'];
    $id = $_GET['id'];
    
    $allowed = false;
    if($user_role == 'responsable' && $new_statut == 'soumis') {
        $allowed = true;
    } elseif($user_role == 'controleur' && $new_statut == 'valide_controleur') {
        $allowed = true;
    } elseif($user_role == 'controleur' && $new_statut == 'rejete_controleur') {
        $allowed = true;
    } elseif($user_role == 'direction' && $new_statut == 'approuve_direction') {
        $allowed = true;
    } elseif($user_role == 'direction' && $new_statut == 'rejete_direction') {
        $allowed = true;
    }
    
    if($allowed) {
        $sql = "UPDATE budgets SET statut = :statut WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':statut' => $new_statut, ':id' => $id]);
        audit_log($user_id, "Changement de statut du budget ID $id vers '$new_statut'", "budgets");
        
        $_SESSION['message'] = "Statut mis à jour !";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Vous n'avez pas la permission pour cette action.";
        $_SESSION['message_type'] = 'danger';
    }
    header('Location: liste.php');
    exit();
}

// --- SUPPRESSION ---
if(isset($_GET['supprimer']) && $user_role == 'admin') {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM budgets WHERE id = :id");
    $stmt->execute([':id' => $id]);
    audit_log($user_id, "Suppression du budget ID $id", "budgets");
    $_SESSION['message'] = "Budget supprimé !";
    $_SESSION['message_type'] = 'warning';
    header('Location: liste.php');
    exit();
}

// --- RÉCUPÉRATION ---
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$where = "1=1";
$params = [];
if(isset($_GET['centre_id']) && $_GET['centre_id'] != '') {
    $where .= " AND b.centre_id = :centre_id";
    $params[':centre_id'] = $_GET['centre_id'];
}
if(isset($_GET['mois']) && $_GET['mois'] != '') {
    $where .= " AND b.mois = :mois";
    $params[':mois'] = $_GET['mois'];
}
if(isset($_GET['annee']) && $_GET['annee'] != '') {
    $where .= " AND b.annee = :annee";
    $params[':annee'] = $_GET['annee'];
}
if(isset($_GET['statut']) && $_GET['statut'] != '') {
    $where .= " AND b.statut = :statut";
    $params[':statut'] = $_GET['statut'];
}

$countSql = "SELECT COUNT(*) as total FROM budgets b WHERE $where";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$total = $stmt->fetch()->total;
$pages = ceil($total / $limit);

$sql = "SELECT b.*, c.nom as centre_nom 
        FROM budgets b 
        JOIN centres c ON b.centre_id = c.id 
        WHERE $where 
        ORDER BY b.annee DESC, b.mois DESC, b.centre_id 
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$budgets = $stmt->fetchAll();

$centres = $pdo->query("SELECT id, nom FROM centres")->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<style>
    .card-header-custom {
        background: rgba(255,255,255,0.03);
        border-bottom: 1px solid rgba(255,255,255,0.06);
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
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
        padding: 12px 14px;
        border-bottom: 1px solid rgba(255,255,255,0.04);
        background: rgba(255,255,255,0.02);
    }
    .table-glass tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
        color: rgba(255,255,255,0.8);
        vertical-align: middle;
    }
    .table-glass tbody tr:hover {
        background: rgba(255,255,255,0.02);
    }
    .table-glass tbody tr:last-child td {
        border-bottom: none;
    }
    .table-glass tbody td strong {
        color: #fff;
    }

    .form-control-glass {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 10px;
        padding: 10px 14px;
        color: #fff;
        transition: 0.3s;
        font-size: 0.85rem;
    }
    .form-control-glass:focus {
        background: rgba(255,255,255,0.06);
        border-color: rgba(255,255,255,0.15);
        box-shadow: 0 0 0 4px rgba(255,255,255,0.02);
        color: #fff;
    }
    .form-control-glass option {
        background: #1a1a2e;
        color: #fff;
    }

    .btn-glass {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.7);
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        transition: 0.3s;
        display: inline-block;
        margin: 2px;
    }
    .btn-glass:hover {
        background: rgba(255,255,255,0.1);
        color: #fff;
        border-color: rgba(255,255,255,0.12);
    }
    
    .btn-glass-primary {
        background: linear-gradient(135deg, #1a2a6c, #5b3cc4);
        border: none;
        color: #fff;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        transition: 0.3s;
        display: inline-block;
        margin: 2px;
    }
    .btn-glass-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(91, 60, 196, 0.25);
        color: #fff;
    }

    .btn-glass-success {
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(16, 185, 129, 0.15);
        color: #34d399;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        transition: 0.3s;
        display: inline-block;
        margin: 2px;
    }
    .btn-glass-success:hover {
        background: rgba(16, 185, 129, 0.25);
        color: #34d399;
    }

    .btn-glass-warning {
        background: rgba(245, 158, 11, 0.15);
        border: 1px solid rgba(245, 158, 11, 0.15);
        color: #fbbf24;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        transition: 0.3s;
        display: inline-block;
        margin: 2px;
    }
    .btn-glass-warning:hover {
        background: rgba(245, 158, 11, 0.25);
        color: #fbbf24;
    }

    .btn-glass-info {
        background: rgba(45, 156, 219, 0.15);
        border: 1px solid rgba(45, 156, 219, 0.15);
        color: #60a5fa;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        transition: 0.3s;
        display: inline-block;
        margin: 2px;
    }
    .btn-glass-info:hover {
        background: rgba(45, 156, 219, 0.25);
        color: #60a5fa;
    }

    .btn-glass-danger {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.15);
        color: #f87171;
        padding: 6px 14px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        transition: 0.3s;
        display: inline-block;
        margin: 2px;
    }
    .btn-glass-danger:hover {
        background: rgba(239, 68, 68, 0.25);
        color: #f87171;
    }

    .pagination-glass .page-link {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.6);
        font-weight: 500;
        padding: 8px 14px;
        margin: 0 2px;
        border-radius: 8px;
        transition: 0.3s;
    }
    .pagination-glass .page-link:hover {
        background: rgba(255,255,255,0.08);
        color: #fff;
    }
    .pagination-glass .page-item.active .page-link {
        background: linear-gradient(135deg, #1a2a6c, #5b3cc4);
        border-color: transparent;
        color: #fff;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card-glass">
            <div class="card-header-custom">
                <h5><i class="fas fa-coins"></i> Liste des Budgets</h5>
                <a href="ajouter.php" class="btn-glass-primary">
                    <i class="fas fa-plus"></i> Nouveau Budget
                </a>
            </div>
            <div class="card-body" style="padding: 20px;">
                <!-- FILTRES -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <select name="centre_id" class="form-control-glass">
                            <option value="">-- Tous les centres --</option>
                            <?php foreach($centres as $c): ?>
                                <option value="<?= $c->id ?>" <?= (isset($_GET['centre_id']) && $_GET['centre_id'] == $c->id) ? 'selected' : '' ?>><?= htmlspecialchars($c->nom) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="mois" class="form-control-glass">
                            <option value="">-- Mois --</option>
                            <?php for($m=1; $m<=12; $m++): ?>
                                <option value="<?= $m ?>" <?= (isset($_GET['mois']) && $_GET['mois'] == $m) ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="annee" class="form-control-glass">
                            <option value="">-- Année --</option>
                            <?php for($a=2024; $a<=2027; $a++): ?>
                                <option value="<?= $a ?>" <?= (isset($_GET['annee']) && $_GET['annee'] == $a) ? 'selected' : '' ?>><?= $a ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="statut" class="form-control-glass">
                            <option value="">-- Statut --</option>
                            <option value="brouillon">Brouillon</option>
                            <option value="soumis">Soumis</option>
                            <option value="valide_controleur">Validé Controleur</option>
                            <option value="approuve_direction">Approuvé Direction</option>
                            <option value="rejete_controleur">Rejeté Controleur</option>
                            <option value="rejete_direction">Rejeté Direction</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn-glass-primary"><i class="fas fa-filter"></i> Filtrer</button>
                        <a href="liste.php" class="btn-glass">Réinitialiser</a>
                    </div>
                </form>

                <!-- TABLEAU -->
                <div class="table-responsive">
                    <table class="table-glass">
                        <thead>
                            <tr>
                                <th>Centre</th>
                                <th>Nature</th>
                                <th>Mois</th>
                                <th>Année</th>
                                <th>Montant prévu</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($budgets) == 0): ?>
                                <tr><td colspan="7" class="text-center text-muted" style="padding:30px; color:rgba(255,255,255,0.3);">Aucun budget trouvé.</td></tr>
                            <?php endif; ?>
                            <?php foreach($budgets as $b): ?>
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
                                <td>
                                    <!-- === BOUTONS RESPONSABLE === -->
                                    <?php if($user_role == 'responsable' && $b->statut == 'brouillon'): ?>
                                        <a href="?statut=soumis&id=<?= $b->id ?>" class="btn-glass-warning" onclick="return confirm('Soumettre ce budget ?')">
                                            <i class="fas fa-paper-plane"></i> Soumettre
                                        </a>
                                    <?php endif; ?>

                                    <!-- === BOUTONS CONTROLEUR === -->
                                    <?php if($user_role == 'controleur' && $b->statut == 'soumis'): ?>
                                        <a href="?statut=valide_controleur&id=<?= $b->id ?>" class="btn-glass-success" onclick="return confirm('Valider ce budget ?')">
                                            <i class="fas fa-check"></i> Valider
                                        </a>
                                        <a href="?statut=rejete_controleur&id=<?= $b->id ?>" class="btn-glass-danger" onclick="return confirm('Rejeter ce budget ?')">
                                            <i class="fas fa-times"></i> Rejeter
                                        </a>
                                    <?php endif; ?>

                                    <!-- === BOUTONS DIRECTION === -->
                                    <?php if($user_role == 'direction' && $b->statut == 'valide_controleur'): ?>
                                        <a href="?statut=approuve_direction&id=<?= $b->id ?>" class="btn-glass-success" onclick="return confirm('Approuver ce budget ?')">
                                            <i class="fas fa-check-double"></i> Approuver
                                        </a>
                                        <a href="?statut=rejete_direction&id=<?= $b->id ?>" class="btn-glass-danger" onclick="return confirm('Rejeter ce budget ?')">
                                            <i class="fas fa-times"></i> Rejeter
                                        </a>
                                    <?php endif; ?>

                                    <!-- === MODIFIER (Responsable ou Admin) === -->
                                    <?php if(($user_role == 'responsable' && $b->statut == 'brouillon') || $user_role == 'admin'): ?>
                                        <a href="modifier.php?id=<?= $b->id ?>" class="btn-glass" style="padding:6px 12px;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    <?php endif; ?>

                                    <!-- === SUPPRIMER (Admin uniquement) === -->
                                    <?php if($user_role == 'admin'): ?>
                                        <a href="?supprimer=<?= $b->id ?>" class="btn-glass-danger" onclick="return confirm('Supprimer ?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <nav class="mt-3">
                    <ul class="pagination pagination-glass">
                        <?php for($i=1; $i<=$pages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&<?= http_build_query(array_diff_key($_GET, ['page' => ''])) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>