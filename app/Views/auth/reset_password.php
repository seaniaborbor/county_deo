<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<form action="<?= site_url('reset-password/' . $token) ?>" method="post">
    <?= csrf_field() ?>
    
    <div class="text-center mb-4">
        <i class="bi bi-lock" style="font-size: 2rem; color: var(--liberia-red);"></i>
        <h5 class="mt-2" style="font-family: 'Playfair Display', serif; color: var(--liberia-blue);">Create New Password</h5>
        <p class="text-muted small">Your new password must be at least 8 characters long.</p>
    </div>
    
    <div class="form-floating mb-3">
        <input type="password" class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" 
               id="password" name="password" placeholder="New Password" required>
        <label for="password">
            <i class="bi bi-key"></i> New Password
        </label>
        <?php if(session('errors.password')): ?>
            <div class="invalid-feedback"><?= session('errors.password') ?></div>
        <?php endif; ?>
    </div>
    
    <div class="form-floating mb-3">
        <input type="password" class="form-control <?= session('errors.confirm_password') ? 'is-invalid' : '' ?>" 
               id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
        <label for="confirm_password">
            <i class="bi bi-shield-check"></i> Confirm Password
        </label>
        <?php if(session('errors.confirm_password')): ?>
            <div class="invalid-feedback"><?= session('errors.confirm_password') ?></div>
        <?php endif; ?>
    </div>
    
    <button type="submit" class="btn-auth">
        <i class="bi bi-check-circle me-2"></i> Reset Password
    </button>
</form>

<div class="divider">
    <span>or</span>
</div>

<div class="text-center">
    <a href="<?= site_url('login') ?>" class="auth-link">
        <i class="bi bi-arrow-left"></i> Back to Login
    </a>
</div>

<?= $this->endSection() ?>