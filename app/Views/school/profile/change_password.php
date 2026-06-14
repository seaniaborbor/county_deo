<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-key"></i> Change Password
                    </h4>
                    <span class="header-badge">Security</span>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('school/change-password/update') ?>" method="post" id="passwordForm">
                        <?= csrf_field() ?>
                        
                        <!-- Current Password -->
                        <div class="mb-4">
                            <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control <?= session('errors.current_password') ? 'is-invalid' : '' ?>" 
                                       id="current_password" name="current_password" required>
                            </div>
                            <?php if (session('errors.current_password')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.current_password') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- New Password -->
                        <div class="mb-4">
                            <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                <input type="password" class="form-control password-strength <?= session('errors.new_password') ? 'is-invalid' : '' ?>" 
                                       id="new_password" name="new_password" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength-meter mt-2">
                                <div class="strength-bar" id="strengthBar"></div>
                                <small class="strength-text" id="strengthText">Password strength: </small>
                            </div>
                            <div class="form-text">Password must be at least 8 characters long and include letters and numbers.</div>
                            <?php if (session('errors.new_password')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.new_password') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                                <input type="password" class="form-control <?= session('errors.confirm_password') ? 'is-invalid' : '' ?>" 
                                       id="confirm_password" name="confirm_password" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="confirm_password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div id="matchMessage" class="form-text"></div>
                            <?php if (session('errors.confirm_password')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.confirm_password') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Password Requirements -->
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Password Requirements:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Minimum 8 characters long</li>
                                <li>At least one uppercase letter (A-Z)</li>
                                <li>At least one lowercase letter (a-z)</li>
                                <li>At least one number (0-9)</li>
                                <li>At least one special character (!@#$%^&*)</li>
                            </ul>
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-save"></i> Change Password
                            </button>
                            <a href="<?= site_url('school/dashboard') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Header Badge */
.header-badge {
    display: inline-block;
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

/* Form Labels */
.form-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

/* Input Group */
.input-group-text {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    color: #6c757d;
}

.form-control {
    border-radius: 0 8px 8px 0;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-control:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
    outline: none;
}

/* Password Strength Meter */
.password-strength-meter {
    margin-top: 0.5rem;
}

.strength-bar {
    height: 4px;
    width: 0%;
    border-radius: 4px;
    transition: width 0.3s ease;
    margin-bottom: 0.25rem;
}

.strength-weak {
    background: #dc3545;
    width: 25%;
}

.strength-fair {
    background: #fd7e14;
    width: 50%;
}

.strength-good {
    background: #ffc107;
    width: 75%;
}

.strength-strong {
    background: #28a745;
    width: 100%;
}

.strength-text {
    font-size: 0.7rem;
    color: #6c757d;
}

/* Form Text */
.form-text {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

/* Alert */
.alert-info {
    background: #e3f2fd;
    border-left: 4px solid #002868;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.8rem;
}

.alert-info i {
    color: #002868;
}

.alert-info ul {
    padding-left: 1.25rem;
}

.alert-info li {
    font-size: 0.75rem;
    margin-bottom: 0.25rem;
}

/* Buttons */
.btn-primary {
    background: #002868;
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    background: #001a4d;
    transform: translateY(-1px);
}

.btn-outline-secondary {
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-size: 0.85rem;
    border: 1px solid #e9ecef;
    color: #6c757d;
    background: white;
}

.btn-outline-secondary:hover {
    background: #f8f9fa;
    border-color: #dee2e6;
}

/* Toggle Password Button */
.toggle-password {
    border-radius: 0 8px 8px 0;
    border: 1px solid #e9ecef;
    border-left: none;
}

.toggle-password:hover {
    background: #f8f9fa;
}

/* Card Body */
.card-body {
    padding: 1.5rem;
}

/* Responsive */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .btn-primary, .btn-outline-secondary {
        flex: 1;
        text-align: center;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
    }
}
</style>

<script>
// Password strength checker
const passwordInput = document.getElementById('new_password');
const strengthBar = document.getElementById('strengthBar');
const strengthText = document.getElementById('strengthText');

function checkPasswordStrength(password) {
    let strength = 0;
    
    // Length check
    if (password.length >= 8) strength++;
    if (password.length >= 12) strength++;
    
    // Uppercase check
    if (/[A-Z]/.test(password)) strength++;
    
    // Lowercase check
    if (/[a-z]/.test(password)) strength++;
    
    // Number check
    if (/[0-9]/.test(password)) strength++;
    
    // Special character check
    if (/[!@#$%^&*]/.test(password)) strength++;
    
    // Determine strength level
    if (password.length === 0) {
        strengthBar.className = 'strength-bar';
        strengthBar.style.width = '0%';
        strengthText.innerHTML = 'Password strength: ';
        return;
    }
    
    if (strength <= 2) {
        strengthBar.className = 'strength-bar strength-weak';
        strengthText.innerHTML = 'Password strength: <span style="color:#dc3545;">Weak</span>';
    } else if (strength <= 4) {
        strengthBar.className = 'strength-bar strength-fair';
        strengthText.innerHTML = 'Password strength: <span style="color:#fd7e14;">Fair</span>';
    } else if (strength <= 5) {
        strengthBar.className = 'strength-bar strength-good';
        strengthText.innerHTML = 'Password strength: <span style="color:#ffc107;">Good</span>';
    } else {
        strengthBar.className = 'strength-bar strength-strong';
        strengthText.innerHTML = 'Password strength: <span style="color:#28a745;">Strong</span>';
    }
}

passwordInput.addEventListener('input', function() {
    checkPasswordStrength(this.value);
    checkPasswordMatch();
});

// Password match checker
const confirmPassword = document.getElementById('confirm_password');
const matchMessage = document.getElementById('matchMessage');

function checkPasswordMatch() {
    const password = passwordInput.value;
    const confirm = confirmPassword.value;
    
    if (confirm.length === 0) {
        matchMessage.innerHTML = '';
        return;
    }
    
    if (password === confirm) {
        matchMessage.innerHTML = '<span style="color:#28a745;"><i class="bi bi-check-circle"></i> Passwords match!</span>';
    } else {
        matchMessage.innerHTML = '<span style="color:#dc3545;"><i class="bi bi-x-circle"></i> Passwords do not match!</span>';
    }
}

confirmPassword.addEventListener('input', checkPasswordMatch);

// Toggle password visibility
document.querySelectorAll('.toggle-password').forEach(button => {
    button.addEventListener('click', function() {
        const targetId = this.dataset.target;
        const input = document.getElementById(targetId);
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    });
});

// Form validation before submit
document.getElementById('passwordForm').addEventListener('submit', function(e) {
    const newPassword = passwordInput.value;
    const confirm = confirmPassword.value;
    const submitBtn = document.getElementById('submitBtn');
    
    if (newPassword !== confirm) {
        e.preventDefault();
        alert('Passwords do not match!');
        return false;
    }
    
    if (newPassword.length < 8) {
        e.preventDefault();
        alert('Password must be at least 8 characters long!');
        return false;
    }
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Changing...';
});
</script>

<?= $this->endSection() ?>