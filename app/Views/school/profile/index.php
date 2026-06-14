<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-building"></i> School Profile
                    </h4>
                    <span class="header-badge status-<?= $school->status ?>"><?= ucfirst($school->status) ?></span>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('school/profile/update') ?>" method="post" id="profileForm">
                        <?= csrf_field() ?>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="school_name" class="form-label">School Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                                    <input type="text" class="form-control" id="school_name" name="school_name" 
                                           value="<?= old('school_name', $school->school_name) ?>" required>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <label for="school_type" class="form-label">School Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="school_type" name="school_type" required>
                                    <option value="">Select Type</option>
                                    <?php foreach ($school_types as $type): ?>
                                        <option value="<?= $type ?>" <?= old('school_type', $school->school_type) == $type ? 'selected' : '' ?>>
                                            <?= $type ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($school_categories as $category): ?>
                                        <option value="<?= $category ?>" <?= old('category', $school->category ?? 'Others') == $category ? 'selected' : '' ?>>
                                            <?= $category ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="principal_name" class="form-label">Principal Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="principal_name" name="principal_name" 
                                           value="<?= old('principal_name', $school->principal_name) ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="text" class="form-control" id="phone" name="phone" 
                                           value="<?= old('phone', $school->phone) ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?= old('email', $school->email) ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" class="form-control" id="address" name="address" 
                                           value="<?= old('address', $school->address) ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="county" class="form-label">County</label>
                                <select class="form-select" id="county" name="county">
                                    <option value="">Select County</option>
                                    <?php foreach ($counties as $county): ?>
                                        <option value="<?= $county ?>" <?= old('county', $school->county) == $county ? 'selected' : '' ?>>
                                            <?= $county ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="district" class="form-label">District</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-pin-map"></i></span>
                                    <input type="text" class="form-control" id="district" name="district" 
                                           value="<?= old('district', $school->district) ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Note:</strong> Changes to your school information will be reviewed by the District Education Office.
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-save"></i> Update Profile
                            </button>
                            <a href="<?= site_url('school/dashboard') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <!-- Logo Upload Section -->
                    <div class="logo-section">
                        <h5 class="section-title"><i class="bi bi-image"></i> School Logo</h5>
                        <div class="row align-items-center">
                            <div class="col-md-3 text-center">
                                <?php if ($school->logo && file_exists(FCPATH . 'assets/uploads/schools/' . $school->logo)): ?>
                                    <img src="<?= base_url('assets/uploads/schools/' . $school->logo) ?>" 
                                         alt="School Logo" class="logo-preview">
                                <?php else: ?>
                                    <div class="logo-placeholder">
                                        <i class="bi bi-building"></i>
                                        <p>No Logo</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-9">
                                <form action="<?= site_url('school/profile/logo') ?>" method="post" enctype="multipart/form-data" id="logoForm">
                                    <?= csrf_field() ?>
                                    <div class="mb-2">
                                        <input type="file" class="form-control" name="logo" accept="image/jpeg,image/png,image/jpg" id="logoInput">
                                        <div class="form-text">Max size: 2MB. Allowed: JPG, JPEG, PNG</div>
                                    </div>
                                    <button type="submit" class="btn btn-outline-success btn-sm" id="uploadBtn">
                                        <i class="bi bi-cloud-upload"></i> Upload Logo
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Header Badge */
.header-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-approved {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.status-pending {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.status-suspended {
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
}

/* Form Labels */
.form-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

/* Input Groups */
.input-group-text {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    color: #6c757d;
}

.form-control, .form-select {
    border-radius: 0 8px 8px 0;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-control:focus, .form-select:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
    outline: none;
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

.btn-outline-success {
    border-radius: 8px;
    font-size: 0.8rem;
    padding: 0.35rem 1rem;
}

/* Logo Section */
.logo-section {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1.25rem;
}

.section-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1rem;
}

.section-title i {
    color: #BF0A30;
    margin-right: 0.5rem;
}

.logo-preview {
    max-height: 100px;
    border-radius: 10px;
    border: 2px solid #e9ecef;
    padding: 0.25rem;
}

.logo-placeholder {
    width: 100px;
    height: 100px;
    background: white;
    border-radius: 10px;
    border: 2px dashed #e9ecef;
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.logo-placeholder i {
    font-size: 2rem;
    color: #adb5bd;
}

.logo-placeholder p {
    margin: 0;
    font-size: 0.7rem;
    color: #6c757d;
}

/* Form Text */
.form-text {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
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
    
    .logo-section .row {
        flex-direction: column;
        text-align: center;
    }
    
    .logo-preview, .logo-placeholder {
        margin-bottom: 1rem;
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
// Form submission handler with loading state
document.getElementById('profileForm')?.addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Updating...';
});

// Logo upload handler
document.getElementById('logoForm')?.addEventListener('submit', function(e) {
    const fileInput = document.getElementById('logoInput');
    const uploadBtn = document.getElementById('uploadBtn');
    
    if (!fileInput.files.length) {
        e.preventDefault();
        alert('Please select a file to upload.');
        return;
    }
    
    const file = fileInput.files[0];
    const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    
    if (!validTypes.includes(file.type)) {
        e.preventDefault();
        alert('Invalid file type. Please upload JPG, JPEG, or PNG images only.');
        return;
    }
    
    if (file.size > 2 * 1024 * 1024) {
        e.preventDefault();
        alert('File size exceeds 2MB limit.');
        return;
    }
    
    uploadBtn.disabled = true;
    uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Uploading...';
});
</script>

<?= $this->endSection() ?>
