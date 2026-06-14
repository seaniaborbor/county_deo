<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<form action="<?= site_url('forgot-password') ?>" method="post">
    <?= csrf_field() ?>
    
    <div class="text-center mb-4">
        <i class="bi bi-key" style="font-size: 2rem; color: var(--liberia-red);"></i>
        <h5 class="mt-2" style="font-family: 'Playfair Display', serif; color: var(--liberia-blue);">Reset Your Password</h5>
        <p class="text-muted small">Enter your email address and we'll send you a link to reset your password.</p>
    </div>
    
    <div class="form-floating mb-3">
        <input type="email" class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>" 
               id="email" name="email" placeholder="Email Address" 
               value="<?= old('email') ?>" required>
        <label for="email">
            <i class="bi bi-envelope"></i> Email Address
        </label>
        <?php if(session('errors.email')): ?>
            <div class="invalid-feedback"><?= session('errors.email') ?></div>
        <?php endif; ?>
    </div>
    
    <button type="submit" class="btn-auth">
        <i class="bi bi-send me-2"></i> Send Reset Link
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