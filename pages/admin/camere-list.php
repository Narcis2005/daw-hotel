<?php

/**
 * @file
 * Pages/admin/camere_list.php.
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/header.php';

requireAdmin();

$rooms = $pdo->query("SELECT * FROM rooms ORDER BY room_number ASC")->fetchAll();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h2><i class="bi bi-door-open-fill"></i> Status Camere</h2>
        <a href="/admin/camere_add" >
            <button class="btn btn-primary"><i class="bi bi-plus-lg"></i> Adaugă Cameră</button>
        </a>
    </div>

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

    <div class="row g-4">
        <?php foreach ($rooms as $room) : ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm <?php echo $room['is_active'] ? '' : 'border-danger bg-light opacity-75' ?>">
                    
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Camera <?php echo e($room['room_number']) ?></span>
                        <?php if ($room['is_active']) : ?>
                            <span class="badge bg-success">ACTIVĂ</span>
                        <?php else : ?>
                            <span class="badge bg-danger">INACTIVĂ</span>
                        <?php endif; ?>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title text-capitalize"><?php echo e($room['type']) ?></h5>
                        
                        <form action="/scripts/admin_room_update" method="POST" class="mb-3">
                            <?php echo csrfInput() ?>
                            <input type="hidden" name="room_id" value="<?php echo $room['id'] ?>">
                            
                            <div class="mb-2">
                                <label class="small text-muted">Preț (RON)</label>
                                <input type="number" name="price" class="form-control form-control-sm" value="<?php echo $room['price'] ?>">
                            </div>

                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                    <?php echo $room['is_active'] ? 'checked' : '' ?>>
                                <label class="form-check-label small">Disponibilă</label>
                            </div>

                            <button type="submit" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-save"></i> Salvează Modificări
                            </button>
                        </form>

                        <hr>

                        <form action="/scripts/admin_room_delete.php" method="POST">
                            <?php echo csrfInput() ?>
                            <input type="hidden" name="room_id" value="<?php echo $room['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                <i class="bi bi-trash"></i> Șterge Camera
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
