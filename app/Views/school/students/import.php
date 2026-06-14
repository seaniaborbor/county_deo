<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-upload"></i> Import Students
                    </h4>
                    <span class="header-badge">Bulk Upload</span>
                </div>
                <div class="card-body p-4">
                    
                    <!-- Instructions Alert -->
                    <div class="alert alert-info">
                        <div class="alert-icon">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <div class="alert-content">
                            <strong>Instructions:</strong>
                            <ol class="mb-0 mt-2">
                                <li>Download the CSV template below</li>
                                <li>Fill in student data following the format</li>
                                <li>Upload the completed CSV file</li>
                                <li>System will validate and import students</li>
                            </ol>
                        </div>
                    </div>
                    
                    <!-- Important Notes Alert -->
                    <div class="alert alert-warning">
                        <div class="alert-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div class="alert-content">
                            <strong>Important Notes:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Current Academic Year: <strong><?= $academic_year->year_name ?></strong></li>
                                <li>Required field: <strong>student_name</strong></li>
                                <li>Valid remarks: <strong><?= implode(', ', $remarks) ?></strong></li>
                                <li>Duplicate entries (by name and class) will be skipped</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Download Template Button -->
                    <div class="template-download">
                        <a href="<?= site_url('school/students/template') ?>" class="btn btn-success btn-lg">
                            <i class="bi bi-download"></i> Download CSV Template
                        </a>
                        <p class="small text-muted mt-2">Open the template in Excel or any text editor to fill your data</p>
                    </div>
                    
                    <div class="divider">
                        <span>OR</span>
                    </div>
                    
                    <!-- Upload Form -->
                    <form action="<?= site_url('school/students/upload') ?>" method="post" enctype="multipart/form-data" id="uploadForm">
                        <?= csrf_field() ?>
                        
                        <input type="hidden" name="academic_year_id" value="<?= $academic_year->id ?>">
                        
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">
                                <i class="bi bi-file-earmark-spreadsheet"></i>
                            </div>
                            <div class="upload-text">
                                <h6>Select CSV File to Upload</h6>
                                <p>Drag and drop or click to browse</p>
                            </div>
                            <input type="file" class="upload-input" id="csv_file" name="csv_file" accept=".csv" required>
                            <div id="fileName" class="file-name"></div>
                        </div>
                        
                        <div class="form-text text-center mt-2">Only CSV files are accepted. Maximum file size: 5MB</div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-upload"></i> Upload and Import
                            </button>
                            <a href="<?= site_url('school/students') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                    
                    <!-- Import Errors -->
                    <?php if (session('import_errors')): ?>
                        <div class="alert alert-danger mt-4">
                            <div class="alert-icon">
                                <i class="bi bi-x-circle"></i>
                            </div>
                            <div class="alert-content">
                                <strong>Import Errors:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach (session('import_errors') as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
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
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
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

.alert-danger {
    background: #f8d7da;
    border-left: 4px solid #dc3545;
}

.alert-danger .alert-icon {
    color: #dc3545;
}

.alert ul, .alert ol {
    padding-left: 1.25rem;
}

.alert li {
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
}

/* Template Download */
.template-download {
    text-align: center;
    margin: 1.5rem 0;
}

.btn-success.btn-lg {
    background: #28a745;
    border: none;
    border-radius: 50px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.2s ease;
}

.btn-success.btn-lg:hover {
    background: #1e7e34;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

/* Divider */
.divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 1.5rem 0;
    color: #6c757d;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #e9ecef;
}

.divider span {
    padding: 0 1rem;
    font-size: 0.8rem;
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
    color: #adb5bd;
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
    margin-top: 0.5rem;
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
const fileInput = document.getElementById('csv_file');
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
        fileInput.files = files;
        const fileName = files[0].name;
        fileNameDisplay.innerHTML = `<i class="bi bi-file-check"></i> Selected: ${fileName}`;
        uploadArea.style.borderColor = '#28a745';
    }
});

// Form submission handler
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    const file = fileInput.files[0];
    
    if (!file) {
        e.preventDefault();
        alert('Please select a CSV file to upload.');
        return;
    }
    
    if (!file.name.endsWith('.csv')) {
        e.preventDefault();
        alert('Please upload a valid CSV file.');
        return;
    }
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Importing...';
});
</script>

<?= $this->endSection() ?>