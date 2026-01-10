<?php

/**
 * @file
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/header.php';

requireAdmin();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Adaugă Cameră Nouă</h4>
                </div>
                <div class="card-body p-4">

                    <?php if (isset($_GET['error'])) : ?>
                        <div class="alert alert-danger"><?php echo e($_GET['error']) ?></div>
                    <?php endif; ?>

                    <form action="/scripts/admin_room_add.php" method="POST" enctype="multipart/form-data">
                        <?php echo csrfInput() ?>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Număr Cameră</label>
                                <input type="text" name="room_number" class="form-control" placeholder="Ex: 101, 204B" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tip Cameră</label>
                                <select name="type" class="form-select" required>
                                    <option value="single">Single</option>
                                    <option value="double">Double</option>
                                    <option value="suite">Suite</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Preț pe noapte (RON)</label>
                            <input type="number" name="price" class="form-control" step="0.01" placeholder="0.00" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descriere</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Dotări, priveliște, etc..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Imagine (Opțional)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">Salvează Camera</button>
                            <a href="/admin/camere-list" class="btn btn-outline-secondary">Anulează</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
