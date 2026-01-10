<?php

/**
 * @file
 * Pages/camere.php.
 */

require_once __DIR__ . '/../includes/header.php';

$filter_type = $_GET['type'] ?? '';
$filter_max_price = $_GET['max_price'] ?? '';

$sql = "SELECT * FROM rooms WHERE is_active = 1";
$params = [];

if (!empty($filter_type)) {
  $sql .= " AND type = ?";
  $params[] = $filter_type;
}

if (!empty($filter_max_price)) {
  $sql .= " AND price <= ?";
  $params[] = $filter_max_price;
}

try {
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $rooms = $stmt->fetchAll();
}
catch (PDOException $e) {
  $rooms = [];
  logActivity($pdo, 'db_error', "Eroare la încărcarea camerelor:" . $e->getMessage());
}

$cursEUR = getCursBNR();
?>

<div class="container py-5">
    <div class="row">
        
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm sticky-top camere-filtre">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtrare</h5>
                </div>
                <div class="card-body">
                    <form action="/camere" method="GET">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tip Cameră</label>
                            <select name="type" class="form-select">
                                <option value="">Toate tipurile</option>
                                <option value="single" <?php echo $filter_type === 'single' ? 'selected' : '' ?>>Single</option>
                                <option value="double" <?php echo $filter_type === 'double' ? 'selected' : '' ?>>Double</option>
                                <option value="suite"  <?php echo $filter_type === 'suite' ? 'selected' : '' ?>>Suite</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Preț Maxim (RON)</label>
                            <div class="input-group">
                                <input type="number" name="max_price" class="form-control" 
                                       placeholder="Ex: 500" 
                                       value="<?php echo e($filter_max_price) ?>">
                                <span class="input-group-text">RON</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Aplică Filtre</button>
                            <a href="/camere" class="btn btn-outline-secondary btn-sm">Resetează</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <h2 class="mb-4 border-bottom pb-2">Oferta Noastră</h2>

            <?php if (empty($rooms)) : ?>
                <div class="alert alert-info text-center py-5">
                    <h4><i class="bi bi-search"></i> Nicio cameră găsită</h4>
                    <p>Nu am găsit camere care să corespundă filtrelor tale. Încearcă să modifici criteriile.</p>
                </div>
            <?php else : ?>
                
                <div class="row g-4">
              <?php foreach ($rooms as $room) : ?>
                <?php
                include __DIR__ . '/../includes/room_card.php';
                ?>
              <?php endforeach; ?>
                </div>

            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php';
