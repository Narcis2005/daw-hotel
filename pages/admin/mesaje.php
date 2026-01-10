<?php

/**
 * @file
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/header.php';

requireStaffOrAdmin();

$stmt = $pdo->query("SELECT * FROM messages ORDER BY id DESC");
$messages = $stmt->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-envelope-paper"></i> Mesaje Clienți</h2>
        <span class="badge bg-primary rounded-pill"><?php echo count($messages) ?> mesaje</span>
    </div>

    <?php if (isset($_GET['success'])) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e($_GET['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Expeditor</th>
                            <th>Subiect</th>
                            <th>Mesaj (Previzualizare)</th>
                            <th class="text-end">Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($messages)) : ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Nu există mesaje noi.
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($messages as $msg) : ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?php echo e($msg['name']) ?></div>
                                    <div class="small text-muted"><?php echo e($msg['email']) ?></div>
                                    <?php if (isset($msg['created_at'])) : ?>
                                        <div class="small text-secondary">
                                            <?php echo date('d.m.Y H:i', strtotime($msg['created_at'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td class="fw-bold text-primary">
                                    <?php echo e($msg['subject']) ?>
                                </td>

                                <td class="text-muted">
                                    <?php echo substr(e($msg['message']), 0, 50) ?>...
                                </td>

                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#msgModal<?php echo $msg['id'] ?>">
                                        <i class="bi bi-eye"></i> Citește
                                    </button>

                                    <form action="/scripts/admin_message_delete.php" method="POST" class="d-inline-block ms-1" onsubmit="return confirm('Sigur ștergi acest mesaj?');">
                                        <?php echo csrfInput() ?>
                                        <input type="hidden" name="id" value="<?php echo $msg['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="msgModal<?php echo $msg['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title"><?php echo e($msg['subject']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>De la:</strong> <?php echo e($msg['name']) ?> &lt;<?php echo e($msg['email']) ?>&gt;</p>
                                            <hr>
                                            <p class="text-break"><?php echo e($msg['message']) ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <a href="mailto:<?php echo e($msg['email']) ?>" class="btn btn-primary">
                                                <i class="bi bi-reply"></i> Răspunde pe Email
                                            </a>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Închide</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
