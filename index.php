<?php 
// index.php - Este în rădăcină, deci calea către includes este directă
require_once __DIR__ . '/includes/header.php'; 
?>

<div class="p-5 mb-4 bg-light rounded-3 shadow-sm" style="background: url('/assets/images/hotel-banner.jpg') no-repeat center center; background-size: cover; height: 500px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); border-radius: 0.3rem;"></div>
    
    <div class="container-fluid py-5 text-white" style="position: relative; z-index: 1;">
        <h1 class="display-5 fw-bold">Bine ați venit la Hotel Project</h1>
        <p class="col-md-8 fs-4">Experiența luxului la prețuri accesibile. Rezervă acum camera perfectă pentru vacanța ta.</p>
        <a href="/camere" class="btn btn-primary btn-lg" type="button">Vezi Camerele & Rezervă</a>
    </div>
</div>

<div class="row align-items-md-stretch mb-5">
    <div class="col-md-4">
        <div class="h-100 p-4 text-white bg-dark rounded-3">
            <h2>Confort Premium</h2>
            <p>Toate camerele noastre sunt dotate cu aer condiționat, Smart TV și Wi-Fi de mare viteză gratuit.</p>
            <a href="/proiect" class="btn btn-outline-light" type="button">Despre Proiect</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="h-100 p-4 bg-light border rounded-3">
            <h2>Locație Centrală</h2>
            <p>Suntem situați în inima orașului, la doar 5 minute de principalele atracții turistice și centre de afaceri.</p>
            <a href="/contact" class="btn btn-outline-secondary" type="button">Contactează-ne</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="h-100 p-4 text-white bg-primary rounded-3">
            <h2>Prețuri Dinamice</h2>
            <p>Prețurile sunt actualizate automat în funcție de cursul BNR (EUR/RON) pentru transparență totală.</p>
            <p class="fs-5 mt-3"><i class="bi bi-graph-up"></i> 1 EUR = <?= getCursBNR() ?> RON</p>
        </div>
    </div>
</div>

<h3 class="pb-2 border-bottom">Recomandările noastre</h3>
<div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
    <div class="col">
        <div class="card h-100 shadow-sm">
            <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Camera Single</text></svg>
            <div class="card-body">
                <h5 class="card-title">Camera Single</h5>
                <p class="card-text">Ideală pentru călătorii de afaceri.</p>
            </div>
            <div class="card-footer bg-transparent border-top-0">
                <a href="/camere" class="btn btn-sm btn-primary w-100">Detalii</a>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 shadow-sm">
            <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Camera Double</text></svg>
            <div class="card-body">
                <h5 class="card-title">Camera Double</h5>
                <p class="card-text">Perfectă pentru cupluri.</p>
            </div>
            <div class="card-footer bg-transparent border-top-0">
                <a href="/camere" class="btn btn-sm btn-primary w-100">Detalii</a>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 shadow-sm">
            <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Suite Deluxe</text></svg>
            <div class="card-body">
                <h5 class="card-title">Suite Deluxe</h5>
                <p class="card-text">Lux și spațiu generos.</p>
            </div>
            <div class="card-footer bg-transparent border-top-0">
                <a href="/camere" class="btn btn-sm btn-primary w-100">Detalii</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>