<?php

/**
 * @file
 * Documentație proiect.
 */

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4 border-bottom pb-3 text-primary">
                <i class="bi bi-folder2-open"></i> Documentație Proiect: Platformă Hotelieră
            </h1>
            
            <div class="card mb-4 shadow-sm">
                <h2 class="card-header bg-primary text-white fs-5">
                    1. Descrierea site-ului
                </h2>
                <div class="card-body">
                    <p>
                        Acest site are ca scop gestionarea completă a activităților unui hotel, oferind o interfață 
                        modernă atât pentru clienți , cât și pentru personalul administrativ.
                    </p>
                    <p><strong>Obiective principale:</strong></p>
                    <ul>
                        <li>Digitalizarea procesului de rezervare (Check-in/Check-out).</li>
                        <li>Gestiunea centralizată a disponibilității camerelor în timp real.</li>
                        <li>Generarea de rapoarte manageriale, export de date și statistici vizuale.</li>
                        <li>Integrarea cu servicii externe (BNR, Google recaptcha).</li>
                    </ul>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <h2 class="card-header bg-success text-white fs-5">
                    2. Arhitectura Sistemului
                </h2>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h3>2.1. Roluri</h3>
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item"><i class="bi bi-shield-lock"></i> <strong>Administrator:</strong> Acces total (CRUD Camere, Utilizatori, Logs, Configurare).</li>
                                <li class="list-group-item"><i class="bi bi-person-badge"></i> <strong>Staff:</strong> Gestionează rezervările și exportă rapoarte.</li>
                                <li class="list-group-item"><i class="bi bi-person"></i> <strong>Client:</strong> Caută camere, efectuează rezervări, vizualizează istoricul propriu.</li>
                                <li class="list-group-item"><i class="bi bi-eye"></i> <strong>Vizitator:</strong> Vizualizează paginile publice și se poate înregistra.</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h3>2.2. Entități Bază de Date</h3>
                            <table class="table table-bordered table-sm text-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tabel</th>
                                        <th>Rol</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td><code>users</code></td><td>Stocare utilizatori, parole (hash) și roluri.</td></tr>
                                    <tr><td><code>rooms</code></td><td>Inventarul camerelor, prețuri și imagini.</td></tr>
                                    <tr><td><code>bookings</code></td><td>Legătura User-Cameră, date calendaristice.</td></tr>
                                    <tr><td><code>messages</code></td><td>Mesajele primite prin formularul de contact.</td></tr>
                                    <tr><td><code>activity_logs</code></td><td>Jurnal de audit.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <h2 class="card-header bg-info text-white fs-5">
                    3. Soluția de Implementare
                </h2>
                <div class="card-body">
                    <p>
                        Arhitectura este de tip <strong>MVC simplificat</strong>. 
                        Routing-ul este gestionat prin <code>.htaccess</code>, iar logica este separată de prezentare.
                    </p>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary border-bottom pb-2">Tehnologii Utilizate</h5>
                            <ul>
                                <li><strong>Backend:</strong> PHP</li>
                                <li><strong>Bază de date:</strong> MySQL / MariaDB.</li>
                                <li><strong>Frontend:</strong> Bootstrap, HTML</li>
                                <li><strong>Integrări:</strong> Parsare XML BNR, Google reCAPTCHA v2.</li>
                                <li><strong>Grafică:</strong> Generare dinamică grafice (JpGraph/GD).</li>
                                <li><strong>Rapoarte:</strong> Export date în format CSV.</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-danger border-bottom pb-2">Securitate Implementată</h5>
                            <ul>
                                <li><strong>SQL Injection:</strong></li>
                                <li><strong>XSS:</strong> Escapare output cu <code>htmlspecialchars</code>.</li>
                                <li><strong>CSRF:</strong> Tokeni unici pe formulare.</li>
                                <li><strong>Auth:</strong> Parole criptate cu <code>password_hash()</code>.</li>
                                <li><strong>Audit:</strong> Logs în baza de date.</li>
                            </ul>
                        </div>
                    </div>

                    <h5 class="text-secondary border-bottom pb-2">Structura Proiectului</h5>
                    <pre class="bg-light p-3 border rounded">
/project-root
├── /assets        (CSS, Imagini, JS)
├── /config        (Conexiune DB)
├── /includes      (Header, Footer, Funcții ajutătoare)
├── /pages         (Fișierele de vizualizare - View)
│   ├── /admin     (Panou administrare)
│   └── ...        (Pagini publice: index, contact, camere)
├── /scripts       (Logica de procesare - Controller)
└── index.php      (Router principal)
                    </pre>                    

                </div>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php';
