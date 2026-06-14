<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Edit User
                    </h4>
                    <span class="header-badge">User ID: #<?= $user->id ?></span>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('admin/users/update/' . $user->id) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= session('errors.username') ? 'is-invalid' : '' ?>" 
                                       id="username" name="username" value="<?= old('username', $user->username) ?>" required>
                                <?php if (session('errors.username')): ?>
                                    <div class="invalid-feedback"><?= session('errors.username') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>" 
                                       id="email" name="email" value="<?= old('email', $user->email) ?>" required>
                                <?php if (session('errors.email')): ?>
                                    <div class="invalid-feedback"><?= session('errors.email') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="password" name="password">
                                <div class="form-text">Leave blank to keep current password</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Current Roles</label>
                                <div class="role-list">
                                    <?php foreach ($user_roles as $roleId): ?>
                                        <?php 
                                            $role = array_filter($roles, function($r) use ($roleId) {
                                                return $r->id == $roleId;
                                            });
                                            $role = reset($role);
                                        ?>
                                        <span class="role-badge role-<?= $role->role_name ?? 'unknown' ?>">
                                            <?= ucfirst($role->role_name ?? 'Unknown') ?>
                                        </span>
                                    <?php endforeach; ?>
                                    <?php if (empty($user_roles)): ?>
                                        <span class="text-muted">No roles assigned</span>
                                    <?php endif; ?>
                                </div>
                                <div class="form-text">Roles can only be changed by creating a new user or via database</div>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" <?= $user->is_active ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="is_active">
                                        <i class="bi bi-check-circle"></i> Active Account
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning mt-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Note:</strong> User roles cannot be modified after creation. To change a user's role, please delete and recreate the user account.
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update User
                            </button>
                            <a href="<?= site_url('admin/users') ?>" class="btn btn-outline-secondary">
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
/* Form Labels */
.form-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

/* Form Controls */
.form-control {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-control:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
}

/* Form Text */
.form-text {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

/* Header Badge */
.header-badge {
    display: inline-block;
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

/* Role List */
.role-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.25rem;
}

.role-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.role-super_admin {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.role-school_admin {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.role-public {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.role-unknown {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

/* Checkbox */
.form-check {
    margin-top: 0.5rem;
}

.form-check-input {
    cursor: pointer;
    width: 1rem;
    height: 1rem;
    margin-top: 0.15rem;
}

.form-check-input:checked {
    background-color: #002868;
    border-color: #002868;
}

.form-check-label {
    font-size: 0.85rem;
    color: #2c3e50;
    cursor: pointer;
    margin-left: 0.25rem;
}

.form-check-label i {
    color: #28a745;
    font-size: 0.8rem;
}

/* Alert */
.alert-warning {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.8rem;
}

.alert-warning i {
    color: #ffc107;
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

<?= $this->endSection() ?>