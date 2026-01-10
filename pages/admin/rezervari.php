<?php

/**
 * @file
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/header.php';

requireStaffOrAdmin();

$filter_status = $_GET['status'] ?? '';
$whereClause = "";
$params = [];

if ($filter_status) {
  $whereClause = "WHERE b.status = ?";
  $params[] = $filter_status;
}

$sql = "SELECT b.*, u.full_name, u.email, r.type, r.room_number 
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN rooms r ON b.room_id = r.id
        $whereClause
        ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar-check"></i> Gestionare Rezervări</h2>
        
        <div class="btn-group">
            <a href="/admin/rezervari" class="btn btn-outline-secondary <?php echo $filter_status == '' ? 'active' : '' ?>">Toate</a>
            <a href="/admin/rezervari?status=pending" class="btn btn-outline-warning <?php echo $filter_status == 'pending' ? 'active' : '' ?>">Noi (Pending)</a>
            <a href="/admin/rezervari?status=confirmed" class="btn btn-outline-success <?php echo $filter_status == 'confirmed' ? 'active' : '' ?>">Confirmate</a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Cameră</th>
                            <th>Perioada</th>
                            <th>Preț</th>
                            <th>Status</th>
                            <th class="text-end">Acțiuni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b) : ?>
                        <tr>
                            <td>#<?php echo $b['id'] ?></td>
                            <td>
                                <div class="fw-bold"><?php echo e($b['full_name']) ?></div>
                                <small class="text-muted"><?php echo e($b['email']) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?php echo ucfirst(e($b['type'])) ?> (<?php echo $b['room_number'] ?>)
                                </span>
                            </td>
                            <td>
                                <div class="small">
                                    <i class="bi bi-arrow-right-circle text-success"></i> <?php echo date('d.m.Y', strtotime($b['check_in'])) ?><br>
                                    <i class="bi bi-arrow-left-circle text-danger"></i> <?php echo date('d.m.Y', strtotime($b['check_out'])) ?>
                                </div>
                            </td>
                            <td class="fw-bold"><?php echo number_format($b['total_price']) ?> RON</td>
                            <td>
                                <?php
                                $badges = [
                                  'pending' => 'bg-warning text-dark',
                                  'confirmed' => 'bg-success',
                                  'completed' => 'bg-info text-dark',
                                  'cancelled' => 'bg-secondary',
                                ];
                                $cls = $badges[$b['status']] ?? 'bg-secondary';
                                ?>
                                <span class="badge <?php echo $cls ?>"><?php echo strtoupper($b['status']) ?></span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    
                                    <?php if ($b['status'] === 'pending') : ?>
                                        <form action="/scripts/admin_update_booking.php" method="POST" class="d-inline">
                                            <?php echo csrfInput() ?>
                                            <input type="hidden" name="booking_id" value="<?php echo $b['id'] ?>">
                                            <input type="hidden" name="new_status" value="confirmed">
                                            <button type="submit" class="btn btn-sm btn-success" title="Confirmă Rezervarea">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($b['status'] === 'confirmed') : ?>
                                        <form action="/scripts/admin_update_booking.php" method="POST" class="d-inline">
                                            <?php echo csrfInput() ?>
                                            <input type="hidden" name="booking_id" value="<?php echo $b['id'] ?>">
                                            <input type="hidden" name="new_status" value="completed">
                                            <button type="submit" class="btn btn-sm btn-info" title="Finalizează Cazarea">
                                                <i class="bi bi-box-arrow-right"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($b['status'] !== 'cancelled' && $b['status'] !== 'completed') : ?>
                                        <form action="/scripts/admin_update_booking.php" method="POST" class="d-inline" onsubmit="return confirm('Sigur anulezi această rezervare?');">
                                            <?php echo csrfInput() ?>
                                            <input type="hidden" name="booking_id" value="<?php echo $b['id'] ?>">
                                            <input type="hidden" name="new_status" value="cancelled">
                                            <button type="submit" class="btn btn-sm btn-danger ms-1" title="Anulează">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <?php if (empty($bookings)) : ?>
                    <div class="p-4 text-center text-muted">Nu există rezervări care să corespundă filtrelor.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
