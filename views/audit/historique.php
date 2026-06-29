<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: /budget-management/views/auth/login.php');
    exit();
}

require_once __DIR__ . '/../../config/database.php';

$user_role = $_SESSION['user_role'] ?? '';

if($user_role != 'admin') {
    $_SESSION['message'] = "Accès interdit !";
    $_SESSION['message_type'] = 'danger';
    header('Location: /budget-management/views/dashboard/index.php');
    exit();
}

$logs = $pdo->query("
    SELECT a.*, u.nom as utilisateur_nom 
    FROM audit_logs a 
    LEFT JOIN utilisateurs u ON a.utilisateur_id = u.id 
    ORDER BY a.date_heure DESC 
    LIMIT 100
")->fetchAll();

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
    .badge-glass {
        background: rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.5);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 600;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card-glass">
            <div class="card-header-custom">
                <h5><i class="fas fa-history"></i> Journal d'Audit</h5>
            </div>
            <div class="card-body" style="padding:20px;">
                <div class="table-responsive">
                    <table class="table-glass">
                        <thead>
                            <tr>
                                <th>Date / Heure</th>
                                <th>Utilisateur</th>
                                <th>Action</th>
                                <th>Table concernée</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($logs) == 0): ?>
                                <tr>
                                    <td colspan="4" class="text-center" style="padding:30px; color:rgba(255,255,255,0.3);">
                                        <i class="fas fa-inbox"></i> Aucun log d'audit pour le moment
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach($logs as $log): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i:s', strtotime($log->date_heure)) ?></td>
                                <td>
                                    <?php if($log->utilisateur_nom): ?>
                                        <strong style="color:#fff;"><?= htmlspecialchars($log->utilisateur_nom) ?></strong>
                                    <?php else: ?>
                                        <span style="color:rgba(255,255,255,0.3);">Système</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($log->action) ?></td>
                                <td>
                                    <?php if($log->table_cible): ?>
                                        <span class="badge-glass"><?= htmlspecialchars($log->table_cible) ?></span>
                                    <?php else: ?>
                                        <span style="color:rgba(255,255,255,0.3);">-</span>
                                    <?php endif; ?>
                                </td>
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