<?php

/**
 * @file
 */

include __DIR__ . '/../includes/header.php'; ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header bg-success text-white">
                <h3 class="text-center font-weight-light my-2">Creare Cont Nou</h3>
            </div>
            <div class="card-body">
                
                <?php if (isset($_GET['error'])) : ?>
                    <div class="alert alert-danger"><?php echo e($_GET['error']) ?></div>
                <?php endif; ?>

                <form action="/scripts/auth_register.php" method="POST">
                    <?php echo csrfInput() ?>

                    <div class="form-floating mb-3">
                        <input class="form-control" name="full_name" type="text" placeholder="Nume" required />
                        <label>Nume Complet</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input class="form-control" name="email" type="email" placeholder="Email" required />
                        <label>Adresă Email</label>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-floating mb-3 mb-md-0">
                                <input class="form-control" name="password" type="password" placeholder="Parolă" required />
                                <label>Parolă</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3 mb-md-0">
                                <input class="form-control" name="confirm_password" type="password" placeholder="Confirmă" required />
                                <label>Confirmă Parola</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 d-flex justify-content-center">
                        <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHA_SITE_KEY ?>"></div>
                    </div>

                    <div class="d-grid mt-4 mb-0">
                        <button type="submit" class="btn btn-success btn-block">Creează Cont</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small"><a href="/login">Ai deja un cont? Autentifică-te aici.</a></div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php';
