<?php

/**
 * @file
 */

include __DIR__ . '/../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header bg-primary text-white">
                <h3 class="text-center font-weight-light my-2">Autentificare</h3>
            </div>
            <div class="card-body">
                
                <?php if (isset($_GET['success'])) : ?>
                    <div class="alert alert-success"><?php echo e($_GET['success']) ?></div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])) : ?>
                    <div class="alert alert-danger"><?php echo e($_GET['error']) ?></div>
                <?php endif; ?>

                <form action="/scripts/auth_login.php" method="POST">
                    <?php echo csrfInput() ?>

                    <div class="form-floating mb-3">
                        <input class="form-control" name="email" type="email" placeholder="name@example.com" required />
                        <label>Email</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" name="password" type="password" placeholder="Parolă" required />
                        <label>Parolă</label>
                    </div>
                    
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-block">Login</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small"><a href="/register">Nu ai cont? Înregistrează-te!</a></div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php';
