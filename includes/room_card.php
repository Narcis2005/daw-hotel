<?php

/**
 * @file
 * Includes/room_card.php.
 */

/**
 * Variabile necesare (care trebuie să existe înainte de include):
 * $room - Array-ul cu datele camerei
 * $cursEUR - Valoarea cursului valutar.
 */

$img = !empty($room['image_path']) ? '/assets/images/' . $room['image_path'] : 'https://placehold.co/600x400?text=Fara+Imagine';
$short_desc = substr(e($room['description']), 0, 100) . '...';
?>

<div class="col-md-6 col-lg-4">
    <div class="card h-100 shadow-sm border-0 transition-hover">
        <img src="<?php echo $img ?>" class="card-img-top" alt="<?php echo e($room['type']) ?>">
        
        <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="card-title text-capitalize mb-0"><?php echo ucfirst(e($room['type'])) ?></h5>
                <span class="badge bg-light text-dark border">#<?php echo e($room['room_number']) ?></span>
            </div>
            
            <p class="card-text text-muted small flex-grow-1">
                <?php echo $short_desc ?>
            </p>
            
            <div class="mt-3 pt-3 border-top">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="h4 text-primary fw-bold mb-0"><?php echo number_format($room['price']) ?> Lei</span>
                        <small class="d-block text-muted">
                            aprox. <?php echo number_format($room['price'] / $cursEUR, 0) ?> €
                        </small>
                    </div>
                </div>

                <?php if (isset($_SESSION['user_id'])) : ?>
                    <a href="/rezervare?room_id=<?php echo $room['id'] ?>" class="btn btn-primary w-100">
                        Rezervă Acum <i class="bi bi-arrow-right"></i>
                    </a>
                <?php else : ?>
                    <a href="/login?error=Trebuie să fii autentificat pentru a rezerva." class="btn btn-outline-dark w-100">
                        Loghează-te pentru a rezerva
                    </a>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>
