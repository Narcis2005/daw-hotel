<?php

/**
 * @file
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/header.php';

requireAdmin();

$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<div class="container py-5">
    <h2 class="mb-4"><i class="bi bi-people-fill"></i> Gestiune Utilizatori</h2>
    
    <?php if (isset($_GET['success'])) : ?>
        <div class="alert alert-success"><?php echo e($_GET['success']) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])) : ?>
        <div class="alert alert-danger"><?php echo e($_GET['error']) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Nume & Email</th>
                            <th>Rol Curent</th>
                            <th>Dată Înregistrare</th>
                            <th class="text-end">Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u) : ?>
                        <tr>
                            <td>#<?php echo $u['id'] ?></td>
                            <td>
                                <div class="fw-bold"><?php echo e($u['full_name']) ?></div>
                                <div class="text-muted small"><?php echo e($u['email']) ?></div>
                            </td>
                            <td>
                            <?php
                            $role = $u['role'];
                            $badge = 'bg-secondary';

                            if ($role === 'admin') {
                              $badge = 'bg-danger';
                            }
                            elseif ($role === 'staff') {
                              $badge = 'bg-warning text-dark';
                            }
                            ?>
                                <span class="badge <?php echo $badge ?> rounded-pill text-uppercase">
                                    <?php echo $u['role'] ?>
                                </span>
                            </td>
                            <td><?php echo date('d.m.Y', strtotime($u['created_at'])) ?></td>
                            
                            <td class="text-end">
                                <?php if ($u['id'] == $_SESSION['user_id']) : ?>
                                    <span class="text-muted small fst-italic">Contul tău</span>
                                <?php else : ?>
                                    
                                    <form action="/scripts/admin_users_action.php" method="POST" class="d-inline-flex gap-2">
                                        <?php echo csrfInput() ?>
                                        <input type="hidden" name="user_id" value="<?php echo $u['id'] ?>">
                                        
                                        <select name="new_role" class="form-select form-select-sm">
                                            <option value="client" <?php echo $u['role'] == 'client' ? 'selected' : '' ?>>Client</option>
                                            <option value="staff" <?php echo $u['role'] == 'staff' ? 'selected' : '' ?>>Staff</option>
                                            <option value="admin" <?php echo $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                        
                                        <button type="submit" name="action" value="update_role" class="btn btn-sm btn-outline-primary" title="Actualizează Rol">
                                            <i class="bi bi-save"></i>
                                        </button>

                                        <div class="vr"></div>

                                        <button type="submit" name="action" value="delete_user" class="btn btn-sm btn-outline-danger" title="Șterge Utilizator" onclick="return confirm('ATENȚIE! Vei șterge definitiv acest utilizator și toate rezervările lui. Continui?');">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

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

<?php require_once __DIR__ . '/../../includes/footer.php';
