<?php

require_once __DIR__ . '/includes/header.php';

$cursEUR = getCursBNR();

try {
  $stmtRooms = $pdo->query("SELECT * FROM rooms WHERE is_active = 1 LIMIT 3");
  $recommendedRooms = $stmtRooms->fetchAll();
}
catch (PDOException $e) {
  $recommendedRooms = [];
  logActivity($pdo, 'db_error', "Eroare la extragere camere: " . $e->getMessage());
}
?>

<div class="p-5 mb-4 bg-dark rounded-3 shadow-lg text-white hero">
    <div class="container-fluid py-5">
        <h1 class="display-4 fw-bold">Eleganță și Confort</h1>
        <p class="col-md-8 fs-4">Descoperă standardele înalte ale ospitalității. Proiect realizat pentru materia Dezvoltarea Aplicațiilor Web.</p>
        <a href="/camere" class="btn btn-primary btn-lg px-5">Rezervă o Cameră</a>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm bg-dark text-white p-3">
            <div class="card-body">
                <h3 class="h4">Confort Premium</h3>
                <p class="text-white-50 small">Dotări de ultimă generație în fiecare cameră, de la Smart TV la sisteme de climatizare silențioase.</p>
                <a href="/proiect" class="btn btn-sm btn-outline-light">Detalii Proiect</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm p-3">
            <div class="card-body">
                <h3 class="h4">Locație Centrală</h3>
                <p class="text-muted small">Situat în inima centrului istoric, hotelul nostru oferă acces rapid la principalele puncte de interes.</p>
                <a href="/contact" class="btn btn-sm btn-outline-primary">Contactează-ne</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm bg-primary text-white p-3">
            <div class="card-body">
                <h3 class="h4">Prețuri Transparente</h3>
                <p class="small">Calculăm automat tarifele în funcție de cursul oficial BNR al zilei.</p>
                <div class="bg-white text-primary rounded p-2 text-center fw-bold">
                    1 EUR = <?php echo $cursEUR ?> RON
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="m-0">Camere Disponibile</h3>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
    <?php if (count($recommendedRooms) > 0) : ?>
        <?php foreach ($recommendedRooms as $room) : ?>
            <?php
            // Includem componenta. Ea va folosi variabila $room din acest loop.
            include __DIR__ . '/includes/room_card.php';
            ?>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="col-12 text-center py-5">
            <div class="alert alert-warning">
                Momentan nu am găsit camere active în baza de date. Te rugăm să verifici tabela <code>rooms</code>.
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php';
