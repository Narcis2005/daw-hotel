<?php

/**
 * @file
 */

require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: /login?error=Te rugăm să te autentifici pentru a rezerva.");
  exit;
}

$room_id = filter_input(INPUT_GET, 'room_id', FILTER_VALIDATE_INT);

if (!$room_id) {
  echo "<div class='container py-5'><div class='alert alert-danger'>Cameră invalidă. <a href='/camere'>Înapoi</a></div></div>";
  require_once __DIR__ . '/../includes/footer.php';
  exit;
}

$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ? AND is_active = 1");
$stmt->execute([$room_id]);
$room = $stmt->fetch();

if (!$room) {
  echo "<div class='container py-5'><div class='alert alert-danger'>Camera nu mai este disponibilă sau nu există.</div></div>";
  require_once __DIR__ . '/../includes/footer.php';
  exit;
}

$cursEUR = getCursBNR();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 overflow-hidden">
                <div class="card-header bg-primary text-white p-4">
                    <h3 class="mb-0">Finalizează Rezervarea</h3>
                    <p class="mb-0 opacity-75">Completează perioada dorită.</p>
                </div>
                
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4 p-3 bg-light rounded border">
                        <?php
                        $img = !empty($room['image_path']) ? '/assets/images/' . $room['image_path'] : 'https://placehold.co/100x100';
                        ?>
                        <img src="<?php echo $img ?>" alt="Room" class="rounded me-3 imagine-camera-rezervare" >
                        <div>
                            <h5 class="mb-1 text-capitalize"><?php echo ucfirst(e($room['type'])) ?> <span class="badge bg-secondary">#<?php echo e($room['room_number']) ?></span></h5>
                            <div class="text-primary fw-bold" id="price-per-night" data-price="<?php echo $room['price'] ?>">
                                <?php echo number_format($room['price']) ?> RON / noapte
                            </div>
                        </div>
                    </div>

                    <?php if (isset($_GET['error'])) : ?>
                        <div class="alert alert-danger"><?php echo e($_GET['error']) ?></div>
                    <?php endif; ?>

                    <form action="/scripts/process_booking.php" method="POST" id="bookingForm">
                        
                        <?php echo csrfInput() ?>
                        
                        <input type="hidden" name="room_id" value="<?php echo $room['id'] ?>">

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Check-In (Sosire)</label>
                                <input type="date" name="check_in" id="check_in" class="form-control form-control-lg" 
                                       min="<?php echo date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Check-Out (Plecare)</label>
                                <input type="date" name="check_out" id="check_out" class="form-control form-control-lg" 
                                       min="<?php echo date('Y-m-d', strtotime('+1 day')) ?>" required>
                            </div>
                        </div>

                        <div class="alert alert-info d-flex justify-content-between align-items-center">
                            <span>
                                <i class="bi bi-calculator"></i> Total estimat (<span id="total-days">0</span> nopți):
                            </span>
                            <span class="h3 mb-0 fw-bold text-dark">
                                <span id="total-price">0</span> RON
                            </span>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-5 shadow-sm">
                            Confirmă Rezervarea
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="/assets/js/calcul_pret_total.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php';
