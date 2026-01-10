<?php
/**
 * @file
 * 
 */

require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: /login");
  exit;
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT b.*, r.type, r.room_number, r.image_path 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        WHERE b.user_id = ? 
        ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();
?>

<div class="container py-5">
    <h2 class="mb-4">Istoricul Rezervărilor Tale</h2>

    <?php if (isset($_GET['success'])) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> <strong>Succes!</strong> Rezervarea a fost înregistrată.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($bookings)) : ?>
       
        <div class="text-center py-5 my-5 bg-light rounded-3 shadow-sm border border-dashed">
            <div class="mb-4">
                <i class="bi bi-calendar-x text-muted" style="font-size: 5rem;"></i>
            </div>
            
            <h3 class="fw-bold text-dark">Nu ai nicio rezervare activă</h3>
            <p class="text-muted col-md-6 mx-auto mb-4">
                Se pare că nu ai planificat nicio vacanță momentan. 
                Explorează camerele noastre și alege-ți sejurul perfect!
            </p>
            
            <a href="/camere" class="btn btn-primary btn-lg px-5 shadow-sm rounded-pill">
                <i class="bi bi-search"></i> Vezi Oferta de Camere
            </a>
        </div>

    <?php else :?>
        
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle bg-white mb-0">
                <thead class="bg-light">
                    <tr>
                        <th scope="col">Cameră</th>
                        <th scope="col">Perioada</th>
                        <th scope="col">Total</th>
                        <th scope="col">Status</th>
                        <th scope="col">Data Rezervării</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b) : ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php $img = !empty($b['image_path']) ? '/assets/images/' . $b['image_path'] : 'https://placehold.co/50'; ?>
                                    <img src="<?php echo $img ?>" class="rounded me-3 imagine-rezervarile-mele">
                                    <div>
                                        <div class="fw-bold text-capitalize"><?php echo ucfirst(e($b['type'])) ?></div>
                                        <small class="text-muted">Camera <?php echo e($b['room_number']) ?></small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div><i class="bi bi-calendar-check text-success"></i> In: <?php echo date('d.m.Y', strtotime($b['check_in'])) ?></div>
                                <div><i class="bi bi-calendar-x text-danger"></i> Out: <?php echo date('d.m.Y', strtotime($b['check_out'])) ?></div>
                            </td>

                            <td class="fw-bold text-primary">
                                <?php echo number_format($b['total_price']) ?> RON
                            </td>

                            <td>
                                <?php
                                $statusColors = [
                                  'pending'   => 'bg-warning text-dark',
                                  'confirmed' => 'bg-success',
                                  'cancelled' => 'bg-secondary',
                                  'completed' => 'bg-info text-dark',
                                ];
                                $badgeClass = $statusColors[$b['status']] ?? 'bg-light text-dark';

                                $statusTradus = [
                                  'pending'   => 'În Așteptare',
                                  'confirmed' => 'Confirmată',
                                  'cancelled' => 'Anulată',
                                  'completed' => 'Finalizată',
                                ];
                                $statusText = $statusTradus[$b['status']] ?? $b['status'];
                                ?>
                                <span class="badge <?php echo $badgeClass ?> rounded-pill">
                                    <?php echo $statusText ?>
                                </span>
                            </td>

                            <td class="text-muted small">
                                <?php echo date('d.m.Y H:i', strtotime($b['created_at'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>