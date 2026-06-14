<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<form action="<?= site_url('login') ?>" method="post">
    <?= csrf_field() ?>
    
    <div class="form-floating mb-3">
        <input type="text" class="form-control <?= session('errors.login') ? 'is-invalid' : '' ?>" 
               id="login" name="login" placeholder="Email or Username" 
               value="<?= old('login') ?>" required>
        <label for="login">
            <i class="bi bi-person"></i> Email or Username
        </label>
        <?php if(session('errors.login')): ?>
            <div class="invalid-feedback"><?= session('errors.login') ?></div>
        <?php endif; ?>
    </div>
    
    <div class="form-floating mb-3">
        <input type="password" class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" 
               id="password" name="password" placeholder="Password" required>
        <label for="password">
            <i class="bi bi-lock"></i> Password
        </label>
        <?php if(session('errors.password')): ?>
            <div class="invalid-feedback"><?= session('errors.password') ?></div>
        <?php endif; ?>
    </div>
    
    <div class="remember-checkbox">
        <input type="checkbox" name="remember" id="remember" <?= old('remember') ? 'checked' : '' ?>>
        <label for="remember">Remember Me</label>
    </div>
    
    <button type="submit" class="btn-auth">
        <i class="bi bi-box-arrow-in-right me-2"></i> Login
    </button>
</form>

<div class="divider">
    <span>or</span>
</div>

<div class="text-center">
    <a href="<?= site_url('forgot-password') ?>" class="auth-link">
        <i class="bi bi-key"></i> Forgot Password?
    </a>
</div>

<div class="text-center mt-3">
    <small class="text-muted">
        <i class="bi bi-shield-lock"></i> Secure Login | Official DEO Portal
    </small>
</div>

<?= $this->endSection() ?>