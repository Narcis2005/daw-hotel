<?php

/**
 * @file
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/header.php';

requireStaffOrAdmin();

$stmt = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'");
$countPending = $stmt->fetchColumn();

$today = date('Y-m-d');
$stmtOcc = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE status = 'confirmed' AND check_in <= ? AND check_out > ?");
$stmtOcc->execute([$today, $today]);
$countOccupied = $stmtOcc->fetchColumn();

$totalIncome = 0;
if ($_SESSION['user_role'] === 'admin') {
  $stmtInc = $pdo->query("SELECT SUM(total_price) FROM bookings WHERE status = 'completed' OR status = 'confirmed'");
  $totalIncome = $stmtInc->fetchColumn() ?: 0;
}
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Panou de Control</h2>
        <span class="badge bg-secondary fs-6 text-uppercase"><?php echo $_SESSION['user_role'] ?></span>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card bg-warning text-dark h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Rezervări Noi</h6>
                            <small>Necesită aprobare</small>
                        </div>
                        <span class="display-4 fw-bold"><?php echo $countPending ?></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Camere Ocupate</h6>
                            <small>Clienți cazați azi</small>
                        </div>
                        <span class="display-4 fw-bold"><?php echo $countOccupied ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($_SESSION['user_role'] === 'admin') : ?>
        <div class="col-md-4">
            <div class="card bg-success text-white h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Venit Total</h6>
                            <small>Toate timpurile</small>
                        </div>
                        <span class="h2 fw-bold mb-0"><?php echo number_format($totalIncome) ?> RON</span>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <h4 class="mb-3 border-bottom pb-2">Acțiuni Rapide</h4>
    <div class="row g-4 mb-5">
        
        <div class="col-md-6 col-lg-3">
            <a href="/admin/rezervari" class="text-decoration-none">
                <div class="card h-100 shadow-sm hover-scale text-center p-4">
                    <i class="bi bi-calendar-check text-primary display-4 mb-3"></i>
                    <h5 class="text-dark">Rezervări</h5>
                    <p class="text-muted small">Confirmă, cazează sau anulează rezervările clienților.</p>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="/admin/mesaje" class="text-decoration-none">
                <div class="card h-100 shadow-sm hover-scale text-center p-4">
                    <i class="bi bi-calendar-check text-primary display-4 mb-3"></i>
                    <h5 class="text-dark">Mesaje Clienți</h5>
                    <p class="text-muted small">Verifica si administreaza mesajele din formular.</p>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="/scripts/export_reservations.php" class="text-decoration-none">
                <div class="card h-100 shadow-sm hover-scale text-center p-4">
                    <i class="bi bi-file-earmark-excel text-primary display-4 mb-3"></i> 
                    <h5 class="text-dark">Export CSV (Excel)</h5>
                    <p class="text-muted small">Descarca un raport excel al rezervarilor</p>

                </div>
            </a>
        </div>

        <?php if ($_SESSION['user_role'] === 'admin') : ?>
            
            <div class="col-md-6 col-lg-3">
                <a href="/admin/users" class="text-decoration-none">
                    <div class="card h-100 shadow-sm hover-scale text-center p-4 border-danger">
                        <i class="bi bi-people text-danger display-4 mb-3"></i>
                        <h5 class="text-dark">Utilizatori</h5>
                        <p class="text-muted small">Gestionează conturile de staff și clienți.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-3">
                <a href="/admin/camere-list" class="text-decoration-none">
                    <div class="card h-100 shadow-sm hover-scale text-center p-4 border-danger">
                        <i class="bi bi-gear text-danger display-4 mb-3"></i>
                        <h5 class="text-dark">Configurare</h5>
                        <p class="text-muted small">Editează prețuri, camere și setări site.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-3">
                <a href="/admin/logs" class="text-decoration-none">
                    <div class="card h-100 shadow-sm hover-scale text-center p-4 border-secondary">
                        <i class="bi bi-shield-lock text-secondary display-4 mb-3"></i>
                        <h5 class="text-dark">Jurnal Activitate</h5>
                        <p class="text-muted small">Monitorizează acțiunile utilizatorilor și securitatea.</p>
                    </div>
                </a>
            </div>
        <?php endif; ?>
    </div>
    <h4 class="mb-3 border-bottom pb-2">Grafic bookings</h4>
    <div class="card shadow-sm mb-5">
        <div class="card-body text-center bg-light">
            <img src="/scripts/chart_analytics.php?>" 
                 class="img-fluid border bg-white p-2" 
                 alt="Grafic Rezervări"
                >
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
