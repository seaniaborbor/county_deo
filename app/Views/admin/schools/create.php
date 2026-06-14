<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-building-add"></i> Register New School
                    </h4>
                    <span class="header-badge">New Registration</span>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('admin/schools/store') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="school_name" class="form-label">School Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= session('errors.school_name') ? 'is-invalid' : '' ?>" 
                                       id="school_name" name="school_name" value="<?= old('school_name') ?>" required>
                                <?php if (session('errors.school_name')): ?>
                                    <div class="invalid-feedback"><?= session('errors.school_name') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="school_type" class="form-label">School Type <span class="text-danger">*</span></label>
                                <select class="form-select <?= session('errors.school_type') ? 'is-invalid' : '' ?>" 
                                        id="school_type" name="school_type" required>
                                    <option value="">Select Type</option>
                                    <?php foreach ($school_types as $type): ?>
                                        <option value="<?= $type ?>" <?= old('school_type') == $type ? 'selected' : '' ?>>
                                            <?= $type ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (session('errors.school_type')): ?>
                                    <div class="invalid-feedback"><?= session('errors.school_type') ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-3">
                                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select <?= session('errors.category') ? 'is-invalid' : '' ?>" 
                                        id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($school_categories as $category): ?>
                                        <option value="<?= $category ?>" <?= old('category') == $category ? 'selected' : '' ?>>
                                            <?= $category ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (session('errors.category')): ?>
                                    <div class="invalid-feedback"><?= session('errors.category') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="principal_name" class="form-label">Principal Name</label>
                                <input type="text" class="form-control" id="principal_name" name="principal_name" 
                                       value="<?= old('principal_name') ?>">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="phone" name="phone" 
                                       value="<?= old('phone') ?>">
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>" 
                                       id="email" name="email" value="<?= old('email') ?>">
                                <?php if (session('errors.email')): ?>
                                    <div class="invalid-feedback"><?= session('errors.email') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="address" name="address" 
                                       value="<?= old('address') ?>">
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="county" class="form-label">County</label>
                                <select class="form-select" id="county" name="county">
                                    <option value="">Select County</option>
                                    <?php foreach ($counties as $county): ?>
                                        <option value="<?= $county ?>" <?= old('county') == $county ? 'selected' : '' ?>>
                                            <?= $county ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="district" class="form-label">District</label>
                                <input type="text" class="form-control" id="district" name="district" 
                                       value="<?= old('district') ?>">
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Note:</strong> After registration, the school will be pending approval. 
                            Upon approval, a school admin account will be automatically created.
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Register School
                            </button>
                            <a href="<?= site_url('admin/schools') ?>" class="btn btn-outline-secondary">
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
/* Form Styles */
.form-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-control:focus, .form-select:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
}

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

/* Alert */
.alert-info {
    background: #e3f2fd;
    border-left: 4px solid #002868;
    border-radius: 8px;
    padding: 1rem;
    font-size: 0.85rem;
}

.alert-info i {
    color: #002868;
}

/* Buttons */
.btn-primary {
    background: #002868;
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-size: 0.85rem;
    font-weight: 500;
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
}

.btn-outline-secondary:hover {
    background: #f8f9fa;
    border-color: #dee2e6;
}

/* Card Body Padding */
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
