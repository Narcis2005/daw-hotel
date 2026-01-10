<?php

/**
 * @file
 */

require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: /login");
  exit;
}

$stmt = $pdo->prepare("SELECT full_name, email, role, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode($user['full_name']) . "&background=0D6EFD&color=fff&size=150";
?>

<div class="container py-5">
    <div class="row">
        
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 text-center p-4">
                <div class="mb-3 d-flex justify-content-center">
                    <img src="<?php echo $avatarUrl ?>" class="rounded-circle shadow-sm" alt="Avatar">
                </div>
                <h4 class="mb-1"><?php echo e($user['full_name']) ?></h4>
                <p class="text-muted mb-2"><?php echo e($user['email']) ?></p>
                
                <span class="badge bg-secondary text-uppercase mb-3"><?php echo $user['role'] ?></span>
                
                <hr>
                <div class="text-start text-muted small">
                    <i class="bi bi-calendar3"></i> Membru din: <br>
                    <strong><?php echo date('d.m.Y', strtotime($user['created_at'])) ?></strong>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            
            <?php if (isset($_GET['success'])) : ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo e($_GET['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])) : ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo e($_GET['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-primary"><i class="bi bi-person-lines-fill"></i> Date Personale</h5>
                </div>
                <div class="card-body">
                    <form action="/scripts/update_profile.php" method="POST">
                        <?php echo csrfInput() ?>
                        <input type="hidden" name="action" value="update_info">

                        <div class="mb-3">
                            <label class="form-label">Nume Complet</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo e($user['full_name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo e($user['email']) ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Salvează Modificările</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-danger"><i class="bi bi-shield-lock"></i> Schimbare Parolă</h5>
                </div>
                <div class="card-body">
                    <form action="/scripts/update_profile.php" method="POST">
                        <?php echo csrfInput() ?>
                        <input type="hidden" name="action" value="change_password">

                        <div class="mb-3">
                            <label class="form-label">Parola Curentă</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        
                        <hr>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Parola Nouă</label>
                                <input type="password" name="new_password" class="form-control" minlength="6" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirmă Parola Nouă</label>
                                <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-outline-danger">Actualizează Parola</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php';
