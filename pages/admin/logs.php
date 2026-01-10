<?php

/**
 * @file
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/header.php';

requireAdmin();


$records_per_page = 50;

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) {
  $page = 1;
}

$offset = ($page - 1) * $records_per_page;

$total_stmt = $pdo->query("SELECT COUNT(*) FROM activity_logs");
$total_rows = $total_stmt->fetchColumn();
$total_pages = ceil($total_rows / $records_per_page);

$sql = "SELECT l.*, u.full_name, u.email, u.role 
        FROM activity_logs l
        LEFT JOIN users u ON l.user_id = u.id
        ORDER BY l.created_at DESC 
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limit', $records_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0"><i class="bi bi-shield-lock-fill"></i> Jurnal Activitate</h2>
            <small class="text-muted">Pagina <?php echo $page ?> din <?php echo $total_pages ?> (Total: <?php echo $total_rows ?> intrări)</small>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Data & Ora</th>
                            <th>Utilizator</th>
                            <th>Acțiune (Cod)</th>
                            <th>Descriere Detaliată</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log) : ?>
                            <?php
                            $rowClass = '';
                            if (strpos($log['action_type'], 'delete') !== FALSE || strpos($log['action_type'], 'fail') !== FALSE) {
                              $rowClass = 'table-danger';
                            }
                            elseif (strpos($log['action_type'], 'create') !== FALSE || strpos($log['action_type'], 'success') !== FALSE) {
                              $rowClass = 'table-success';
                            }
                            elseif (strpos($log['action_type'], 'update') !== FALSE) {
                              $rowClass = 'table-warning';
                            }
                            ?>
                            
                            <tr class="<?php echo $rowClass ?>">
                                <td class="text-nowrap text-muted">
                                    <?php echo date('d.m.Y H:i:s', strtotime($log['created_at'])) ?>
                                </td>
                                <td>
                                    <?php if ($log['full_name']) : ?>
                                        <div class="fw-bold">
                                            <?php echo e($log['full_name']) ?>
                                            <span class="badge bg-secondary text-uppercase" >
                                                <?php echo e($log['role']) ?>
                                            </span>
                                        </div>
                                        <div class="text-muted small"><?php echo e($log['email']) ?></div>
                                    <?php else : ?>
                                        <span class="text-muted fst-italic">Utilizator Șters / Sistem</span>
                                    <?php endif; ?>
                                </td>
                                <td><code><?php echo e($log['action_type']) ?></code></td>
                                <td><?php echo e($log['details']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if (empty($logs)) : ?>
                <div class="p-4 text-center text-muted">Nu există înregistrări pe această pagină.</div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($total_pages > 1) : ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            
            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?php echo $page - 1 ?>">
                    <i class="bi bi-chevron-left"></i> Anterior
                </a>
            </li>

            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++) : ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?php echo $i ?>"><?php echo $i ?></a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?php echo $page + 1 ?>">
                    Următor <i class="bi bi-chevron-right"></i>
                </a>
            </li>
            
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
