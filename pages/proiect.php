<?php

/**
 * @file
 */

include __DIR__ . '/../includes/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <h1 class="mb-4 border-bottom pb-2">Documentație Proiect: Platformă Hotelieră</h1>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                1. Descrierea Aplicației Web
            </div>
            <div class="card-body">
                <p>
                    Această aplicație web are ca scop gestionarea activităților unui hotel, oferind o interfață 
                    atât pentru clienți (rezervări, vizualizare camere), cât și pentru personalul administrativ 
                    (gestiune camere, utilizatori, rapoarte).
                </p>
                <p><strong>Obiective principale:</strong></p>
                <ul>
                    <li>Digitalizarea procesului de rezervare a camerelor.</li>
                    <li>Gestiunea centralizată a disponibilității camerelor.</li>
                    <li>Generarea de rapoarte manageriale și statistici de utilizare.</li>
                </ul>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                2. Arhitectura Sistemului
            </div>
            <div class="card-body">
                <h5>2.1. Roluri și Actori</h5>
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Administrator:</strong> Acces total (CRUD Camere, Utilizatori, Statistici).</li>
                    <li class="list-group-item"><strong>Personal (Staff):</strong> Gestionează rezervările (Check-in/Check-out).</li>
                    <li class="list-group-item"><strong>Client:</strong> Caută camere, efectuează rezervări, vizualizează istoric.</li>
                    <li class="list-group-item"><strong>Vizitator:</strong> Vizualizează paginile publice și se poate înregistra.</li>
                </ul>

                <h5>2.2. Entități Principale (Baza de Date)</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Entitate</th>
                                <th>Descriere</th>
                                <th>Atribute Cheie</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Users</td>
                                <td>Utilizatorii sistemului</td>
                                <td>id, email, password_hash, role</td>
                            </tr>
                            <tr>
                                <td>Rooms</td>
                                <td>Camerele hotelului</td>
                                <td>id, type, price, is_active</td>
                            </tr>
                            <tr>
                                <td>Bookings</td>
                                <td>Rezervările efectuate</td>
                                <td>id, user_id, room_id, check_in, status</td>
                            </tr>
                            <tr>
                                <td>Activity_Logs</td>
                                <td>Statistici și istoric</td>
                                <td>id, action_type, details, ip</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                3. Soluția de Implementare & UML
            </div>
            <div class="card-body">
                <h5>3.1. Tehnologii Utilizate</h5>
                <p>
                    Arhitectura este de tip <strong>MVC simplificat</strong> (Model-View-Controller). 
                    Toate cererile sunt procesate prin <code>.htaccess</code> (Clean URLs).
                </p>
                <ul>
                    <li><strong>Backend:</strong> PHP 8 (Vanilla) cu PDO pentru baza de date.</li>
                    <li><strong>Frontend:</strong> HTML5, Bootstrap 5, SCSS.</li>
                    <li><strong>Database:</strong> MySQL / MariaDB.</li>
                    <li><strong>Integrări:</strong> Parsare XML Curs Valutar BNR.</li>
                </ul>

                <hr>

                <h5>3.2. Diagrama Use-Case (Descriere)</h5>
                <p><em>Diagrama ilustrează interacțiunile actorilor cu sistemul.</em></p>
                
                <div class="alert alert-secondary">
                    <strong>Diagramă Conceptuală:</strong><br>
                    [Client] --> (Caută Cameră) --> (Rezervă Cameră)<br>
                    [Client] --> (Login/Register)<br>
                    [Admin] --> (CRUD Camere) --> (Vezi Rapoarte)<br>
                    [Sistem BNR] --> (Actualizare Prețuri EUR)
                </div>

                <h5>3.3. Fluxul de Date (Data Flow)</h5>
                <p>
                    Utilizatorul accesează URL-ul -> <code>.htaccess</code> rescrie ruta -> 
                    Paginile din folderul <code>pages/</code> sunt încărcate -> 
                    <code>functions.php</code> procesează logica -> 
                    Interogare MySQL -> Răspuns HTML către browser.
                </p>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php';
