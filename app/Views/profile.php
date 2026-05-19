<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<div class="card">
    <div class="card-body">

        <div class="row mb-3">
            <div class="col-lg-12">
                <h6 class="fw-bold text-primary">Profile Information</h6>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label">Username</div>
            <div class="col-lg-9 col-md-8">
                <?= $username; ?> <span class="badge bg-danger"><?= $role; ?></span>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label">Email</div>
            <div class="col-lg-9 col-md-8 text-primary"><?= $email; ?></div>
        </div>
        

        <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label">Login Time</div>
            <div class="col-lg-9 col-md-8"><?= $login_time; ?></div>
        </div>

        <div class="row mb-2">
            <div class="col-lg-3 col-md-4 label">Status</div>
            <div class="col-lg-9 col-md-8">
                <span class="badge bg-success">
                    <i class="bi bi-check-circle me-1"></i> Sudah Login
                </span>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection(); ?>