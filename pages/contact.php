<?php

/**
 * @file
 */

include __DIR__ . '/../includes/header.php'; ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0"><i class="bi bi-envelope"></i> Contactați-ne</h3>
            </div>
            <div class="card-body p-4">
                
                <?php if (isset($_GET['success'])) : ?>
                    <div class="alert alert-success">Mesajul a fost trimis! Vă vom răspunde curând.</div>
                <?php endif; ?>
                <?php if (isset($_GET['error'])) : ?>
                    <div class="alert alert-danger"><?php echo e($_GET['error']) ?></div>
                <?php endif; ?>

                <form action="/scripts/process_contact.php" method="POST">
                    <?php echo csrfInput() ?>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nume Complet</label>
                            <input type="text" name="name" class="form-control" required placeholder="Ion Popescu">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required placeholder="email@exemplu.ro">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Subiect</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mesaj</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>

                    <div class="mb-4 d-flex justify-content-center">
                        <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY ?>"></div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-send"></i> Trimite Mesajul
                    </button>
                </form>
            </div>
        </div>
        
        <div class="mt-4 text-center">
            <p class="text-muted">Ne puteți găsi și la telefon: <strong>0777 777 777</strong> sau fizic la adresa din centrul orașului.</p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php';
