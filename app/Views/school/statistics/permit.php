<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-file-pdf"></i> Registration Permit Submission
                    </h4>
                    <span class="header-badge">Annual Requirement</span>
                </div>
                <div class="card-body p-4">
                    
                    <!-- Academic Year Info -->
                    <div class="alert alert-info">
                        <div class="alert-icon">
                            <i class="bi bi-calendar"></i>
                        </div>
                        <div class="alert-content">
                            <strong>Academic Year:</strong> <?= $academic_year->year_name ?>
                            <br>
                            <strong>Deadline:</strong> Within 2 weeks after final exams
                        </div>
                    </div>
                    
                    <!-- Existing Permit Warning -->
                    <?php if ($existing_permit): ?>
                        <div class="alert alert-warning">
                            <div class="alert-icon">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <div class="alert-content">
                                You have already submitted a permit for this academic year. 
                                Submitting again will replace the existing file.
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= site_url('school/statistics/submit-permit') ?>" method="post" enctype="multipart/form-data" id="permitForm">
                        <?= csrf_field() ?>
                        
                        <!-- PDF Upload Area -->
                        <div class="mb-4">
                            <label for="permit_file" class="form-label">Registration Permit (PDF) <span class="text-danger">*</span></label>
                            <div class="upload-area" id="uploadArea">
                                <div class="upload-icon">
                                    <i class="bi bi-file-pdf"></i>
                                </div>
                                <div class="upload-text">
                                    <h6>Select PDF File to Upload</h6>
                                    <p>Drag and drop or click to browse</p>
                                </div>
                                <input type="file" class="upload-input" id="permit_file" name="permit_file" accept=".pdf" required>
                                <div id="fileName" class="file-name"></div>
                            </div>
                            <div class="form-text">Maximum file size: 5MB. Only PDF files accepted.</div>
                            <?php if (session('errors.permit_file')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.permit_file') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Description / Notes <span class="text-danger">*</span></label>
                            <textarea class="form-control <?= session('errors.description') ? 'is-invalid' : '' ?>" 
                                      id="description" name="description" rows="10" required 
                                      placeholder="Provide at least three paragraphs describing:&#10;&#10;1. School's performance this academic year&#10;2. Challenges faced and solutions implemented&#10;3. Plans for the next academic year&#10;4. Any additional relevant information"><?= old('description', $existing_permit->description ?? '') ?></textarea>
                            <div class="form-text">Minimum 3 paragraphs (at least 50 characters)</div>
                            <?php if (session('errors.description')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.description') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-upload"></i> Submit Registration Permit
                            </button>
                            <a href="<?= site_url('school/dashboard') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                    
                    <!-- Status Display -->
                    <?php if ($existing_permit && $existing_permit->status == 'approved'): ?>
                        <div class="alert alert-success mt-4">
                            <div class="alert-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div class="alert-content">
                                <strong>Status:</strong> Your permit has been approved by DEO.
                            </div>
                        </div>
                    <?php elseif ($existing_permit && $existing_permit->status == 'rejected'): ?>
                        <div class="alert alert-danger mt-4">
                            <div class="alert-icon">
                                <i class="bi bi-x-circle"></i>
                            </div>
                            <div class="alert-content">
                                <strong>Status:</strong> Your permit was rejected.
                                <?php if ($existing_permit->review_comments): ?>
                                    <br><strong>Feedback:</strong> <?= esc($existing_permit->review_comments) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php elseif ($existing_permit): ?>
                        <div class="alert alert-secondary mt-4">
                            <div class="alert-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="alert-content">
                                <strong>Status:</strong> Your permit is pending review.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Header Badge */
.header-badge {
    display: inline-block;
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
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

/* Alerts */
.alert {
    display: flex;
    gap: 1rem;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.alert-icon {
    flex-shrink: 0;
    font-size: 1.2rem;
}

.alert-content {
    flex: 1;
}

.alert-info {
    background: #e3f2fd;
    border-left: 4px solid #002868;
}

.alert-info .alert-icon {
    color: #002868;
}

.alert-warning {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
}

.alert-warning .alert-icon {
    color: #ffc107;
}

.alert-success {
    background: #d4edda;
    border-left: 4px solid #28a745;
}

.alert-success .alert-icon {
    color: #28a745;
}

.alert-danger {
    background: #f8d7da;
    border-left: 4px solid #dc3545;
}

.alert-danger .alert-icon {
    color: #dc3545;
}

.alert-secondary {
    background: #e9ecef;
    border-left: 4px solid #6c757d;
}

.alert-secondary .alert-icon {
    color: #6c757d;
}

/* Upload Area */
.upload-area {
    border: 2px dashed #e9ecef;
    border-radius: 16px;
    padding: 2rem;
    text-align: center;
    background: #f8f9fa;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
}

.upload-area:hover {
    border-color: #002868;
    background: #f8f9fa;
}

.upload-area.drag-over {
    border-color: #002868;
    background: rgba(0, 40, 104, 0.05);
}

.upload-icon {
    font-size: 3rem;
    color: #dc3545;
    margin-bottom: 1rem;
}

.upload-text h6 {
    margin-bottom: 0.25rem;
    color: #2c3e50;
}

.upload-text p {
    font-size: 0.8rem;
    color: #6c757d;
    margin: 0;
}

.upload-input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.file-name {
    margin-top: 0.75rem;
    font-size: 0.8rem;
    color: #28a745;
    font-weight: 500;
}

/* Form Text */
.form-text {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

/* Textarea */
textarea.form-control {
    border-radius: 12px;
    border: 1px solid #e9ecef;
    padding: 0.75rem;
    font-size: 0.85rem;
    line-height: 1.6;
}

textarea.form-control:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
    outline: none;
}

/* Invalid Feedback */
.invalid-feedback {
    font-size: 0.7rem;
    margin-top: 0.25rem;
    color: #dc3545;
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
    
    .alert {
        flex-direction: column;
        text-align: center;
    }
    
    .alert-icon {
        text-align: center;
    }
    
    .btn-primary, .btn-outline-secondary {
        flex: 1;
        text-align: center;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
    }
    
    .upload-area {
        padding: 1.5rem;
    }
    
    .upload-icon {
        font-size: 2rem;
    }
}
</style>

<script>
// File upload area drag and drop
const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('permit_file');
const fileNameDisplay = document.getElementById('fileName');

// Click on upload area triggers file input
uploadArea.addEventListener('click', function(e) {
    if (e.target !== fileInput) {
        fileInput.click();
    }
});

// File selection handler
fileInput.addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        const fileName = this.files[0].name;
        const fileSize = this.files[0].size;
        
        if (fileSize > 5 * 1024 * 1024) {
            alert('File size exceeds 5MB limit. Please select a smaller file.');
            this.value = '';
            fileNameDisplay.innerHTML = '';
            uploadArea.style.borderColor = '#e9ecef';
            return;
        }
        
        fileNameDisplay.innerHTML = `<i class="bi bi-file-check"></i> Selected: ${fileName}`;
        uploadArea.style.borderColor = '#28a745';
    } else {
        fileNameDisplay.innerHTML = '';
        uploadArea.style.borderColor = '#e9ecef';
    }
});

// Drag and drop handlers
uploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('drag-over');
});

uploadArea.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.classList.remove('drag-over');
});

uploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('drag-over');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        const file = files[0];
        
        if (!file.name.endsWith('.pdf')) {
            alert('Please upload a valid PDF file.');
            return;
        }
        
        if (file.size > 5 * 1024 * 1024) {
            alert('File size exceeds 5MB limit.');
            return;
        }
        
        fileInput.files = files;
        fileNameDisplay.innerHTML = `<i class="bi bi-file-check"></i> Selected: ${file.name}`;
        uploadArea.style.borderColor = '#28a745';
    }
});

// Form submission handler
document.getElementById('permitForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    const file = fileInput.files[0];
    const description = document.getElementById('description').value.trim();
    
    if (!file) {
        e.preventDefault();
        alert('Please select a PDF file to upload.');
        return;
    }
    
    if (!file.name.endsWith('.pdf')) {
        e.preventDefault();
        alert('Please upload a valid PDF file.');
        return;
    }
    
    if (description.length < 50) {
        e.preventDefault();
        alert('Description must be at least 50 characters. Please provide a detailed description.');
        return;
    }
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Submitting...';
});
</script>

<?= $this->endSection() ?>