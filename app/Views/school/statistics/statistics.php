<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-graph-up"></i> Annual School Statistics
                    </h4>
                </div>
                <div class="card-body">
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Academic Year:</strong> <?= $academic_year->year_name ?>
                        <br>
                        <strong>Submission Period:</strong> Within one week after final exams
                    </div>
                    
                    <?php if ($existing_report): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-pencil-square"></i>
                            You have already submitted statistics for this academic year. 
                            Submitting again will update the existing record.
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= site_url('school/statistics/submit-statistics') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <h5 class="mb-3">Student Enrollment</h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="total_male_students" class="form-label">Total Male Students *</label>
                                <input type="number" class="form-control <?= session('errors.total_male_students') ? 'is-invalid' : '' ?>" 
                                       id="total_male_students" name="total_male_students" 
                                       value="<?= old('total_male_students', $existing_report->total_male_students ?? 0) ?>" required>
                                <?php if (session('errors.total_male_students')): ?>
                                    <div class="invalid-feedback"><?= session('errors.total_male_students') ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="total_female_students" class="form-label">Total Female Students *</label>
                                <input type="number" class="form-control <?= session('errors.total_female_students') ? 'is-invalid' : '' ?>" 
                                       id="total_female_students" name="total_female_students" 
                                       value="<?= old('total_female_students', $existing_report->total_female_students ?? 0) ?>" required>
                                <?php if (session('errors.total_female_students')): ?>
                                    <div class="invalid-feedback"><?= session('errors.total_female_students') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <h5 class="mb-3">Dropout Statistics</h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="dropout_male" class="form-label">Male Dropouts *</label>
                                <input type="number" class="form-control <?= session('errors.dropout_male') ? 'is-invalid' : '' ?>" 
                                       id="dropout_male" name="dropout_male" 
                                       value="<?= old('dropout_male', $existing_report->dropout_male ?? 0) ?>" required>
                                <?php if (session('errors.dropout_male')): ?>
                                    <div class="invalid-feedback"><?= session('errors.dropout_male') ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="dropout_female" class="form-label">Female Dropouts *</label>
                                <input type="number" class="form-control <?= session('errors.dropout_female') ? 'is-invalid' : '' ?>" 
                                       id="dropout_female" name="dropout_female" 
                                       value="<?= old('dropout_female', $existing_report->dropout_female ?? 0) ?>" required>
                                <?php if (session('errors.dropout_female')): ?>
                                    <div class="invalid-feedback"><?= session('errors.dropout_female') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <h5 class="mb-3">Academic Results</h5>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="total_promoted" class="form-label">Total Promoted Students *</label>
                                <input type="number" class="form-control <?= session('errors.total_promoted') ? 'is-invalid' : '' ?>" 
                                       id="total_promoted" name="total_promoted" 
                                       value="<?= old('total_promoted', $existing_report->total_promoted ?? 0) ?>" required>
                                <?php if (session('errors.total_promoted')): ?>
                                    <div class="invalid-feedback"><?= session('errors.total_promoted') ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="total_failed" class="form-label">Total Failed Students *</label>
                                <input type="number" class="form-control <?= session('errors.total_failed') ? 'is-invalid' : '' ?>" 
                                       id="total_failed" name="total_failed" 
                                       value="<?= old('total_failed', $existing_report->total_failed ?? 0) ?>" required>
                                <?php if (session('errors.total_failed')): ?>
                                    <div class="invalid-feedback"><?= session('errors.total_failed') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="additional_notes" class="form-label">Additional Notes</label>
                            <textarea class="form-control" id="additional_notes" name="additional_notes" rows="4"><?= old('additional_notes', $existing_report->additional_notes ?? '') ?></textarea>
                            <small class="text-muted">Any additional information about the statistics</small>
                        </div>
                        
                        <div class="alert alert-secondary">
                            <i class="bi bi-calculator"></i>
                            <strong>Auto-calculated totals:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Total Students = Male + Female</li>
                                <li>Total Dropouts = Male Dropouts + Female Dropouts</li>
                                <li>Promoted + Failed ≤ Total Students</li>
                            </ul>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Submit Statistics
                            </button>
                            <a href="<?= site_url('school/dashboard') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                    
                    <?php if ($existing_report && $existing_report->status == 'approved'): ?>
                        <div class="alert alert-success mt-4">
                            <i class="bi bi-check-circle"></i>
                            <strong>Status:</strong> Your statistics have been approved by DEO.
                        </div>
                    <?php elseif ($existing_report && $existing_report->status == 'rejected'): ?>
                        <div class="alert alert-danger mt-4">
                            <i class="bi bi-x-circle"></i>
                            <strong>Status:</strong> Your statistics were rejected.
                            <?php if ($existing_report->review_comments): ?>
                                <br><strong>Feedback:</strong> <?= esc($existing_report->review_comments) ?>
                            <?php endif; ?>
                        </div>
                    <?php elseif ($existing_report): ?>
                        <div class="alert alert-secondary mt-4">
                            <i class="bi bi-clock-history"></i>
                            <strong>Status:</strong> Your statistics are pending review.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-calculate totals for display
    const maleInput = document.getElementById('total_male_students');
    const femaleInput = document.getElementById('total_female_students');
    const dropoutMale = document.getElementById('dropout_male');
    const dropoutFemale = document.getElementById('dropout_female');
    const promoted = document.getElementById('total_promoted');
    const failed = document.getElementById('total_failed');
    
    function updateInfo() {
        const male = parseInt(maleInput.value) || 0;
        const female = parseInt(femaleInput.value) || 0;
        const total = male + female;
        const totalDropout = (parseInt(dropoutMale.value) || 0) + (parseInt(dropoutFemale.value) || 0);
        const totalResults = (parseInt(promoted.value) || 0) + (parseInt(failed.value) || 0);
        
        console.log(`Total: ${total}, Dropouts: ${totalDropout}, Results: ${totalResults}`);
    }
    
    maleInput.addEventListener('input', updateInfo);
    femaleInput.addEventListener('input', updateInfo);
    dropoutMale.addEventListener('input', updateInfo);
    dropoutFemale.addEventListener('input', updateInfo);
    promoted.addEventListener('input', updateInfo);
    failed.addEventListener('input', updateInfo);
</script>

<?= $this->endSection() ?><?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-graph-up"></i> Annual School Statistics
                    </h4>
                    <span class="header-badge">Required Submission</span>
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
                            <strong>Submission Period:</strong> Within one week after final exams
                        </div>
                    </div>
                    
                    <!-- Existing Report Warning -->
                    <?php if ($existing_report): ?>
                        <div class="alert alert-warning">
                            <div class="alert-icon">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <div class="alert-content">
                                You have already submitted statistics for this academic year. 
                                Submitting again will update the existing record.
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= site_url('school/statistics/submit-statistics') ?>" method="post" id="statisticsForm">
                        <?= csrf_field() ?>
                        
                        <!-- Student Enrollment Section -->
                        <div class="form-section">
                            <h5 class="section-title"><i class="bi bi-people"></i> Student Enrollment</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="total_male_students" class="form-label">Total Male Students <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-gender-male"></i></span>
                                        <input type="number" class="form-control <?= session('errors.total_male_students') ? 'is-invalid' : '' ?>" 
                                               id="total_male_students" name="total_male_students" 
                                               value="<?= old('total_male_students', $existing_report->total_male_students ?? 0) ?>" required>
                                    </div>
                                    <?php if (session('errors.total_male_students')): ?>
                                        <div class="invalid-feedback d-block"><?= session('errors.total_male_students') ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="total_female_students" class="form-label">Total Female Students <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-gender-female"></i></span>
                                        <input type="number" class="form-control <?= session('errors.total_female_students') ? 'is-invalid' : '' ?>" 
                                               id="total_female_students" name="total_female_students" 
                                               value="<?= old('total_female_students', $existing_report->total_female_students ?? 0) ?>" required>
                                    </div>
                                    <?php if (session('errors.total_female_students')): ?>
                                        <div class="invalid-feedback d-block"><?= session('errors.total_female_students') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dropout Statistics Section -->
                        <div class="form-section">
                            <h5 class="section-title"><i class="bi bi-exclamation-triangle"></i> Dropout Statistics</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="dropout_male" class="form-label">Male Dropouts <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-gender-male"></i></span>
                                        <input type="number" class="form-control <?= session('errors.dropout_male') ? 'is-invalid' : '' ?>" 
                                               id="dropout_male" name="dropout_male" 
                                               value="<?= old('dropout_male', $existing_report->dropout_male ?? 0) ?>" required>
                                    </div>
                                    <?php if (session('errors.dropout_male')): ?>
                                        <div class="invalid-feedback d-block"><?= session('errors.dropout_male') ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="dropout_female" class="form-label">Female Dropouts <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-gender-female"></i></span>
                                        <input type="number" class="form-control <?= session('errors.dropout_female') ? 'is-invalid' : '' ?>" 
                                               id="dropout_female" name="dropout_female" 
                                               value="<?= old('dropout_female', $existing_report->dropout_female ?? 0) ?>" required>
                                    </div>
                                    <?php if (session('errors.dropout_female')): ?>
                                        <div class="invalid-feedback d-block"><?= session('errors.dropout_female') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Academic Results Section -->
                        <div class="form-section">
                            <h5 class="section-title"><i class="bi bi-trophy"></i> Academic Results</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="total_promoted" class="form-label">Total Promoted Students <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                                        <input type="number" class="form-control <?= session('errors.total_promoted') ? 'is-invalid' : '' ?>" 
                                               id="total_promoted" name="total_promoted" 
                                               value="<?= old('total_promoted', $existing_report->total_promoted ?? 0) ?>" required>
                                    </div>
                                    <?php if (session('errors.total_promoted')): ?>
                                        <div class="invalid-feedback d-block"><?= session('errors.total_promoted') ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="total_failed" class="form-label">Total Failed Students <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-x-circle"></i></span>
                                        <input type="number" class="form-control <?= session('errors.total_failed') ? 'is-invalid' : '' ?>" 
                                               id="total_failed" name="total_failed" 
                                               value="<?= old('total_failed', $existing_report->total_failed ?? 0) ?>" required>
                                    </div>
                                    <?php if (session('errors.total_failed')): ?>
                                        <div class="invalid-feedback d-block"><?= session('errors.total_failed') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Additional Notes -->
                        <div class="form-section">
                            <label for="additional_notes" class="form-label">Additional Notes</label>
                            <textarea class="form-control" id="additional_notes" name="additional_notes" rows="4" 
                                      placeholder="Any additional information about the statistics..."><?= old('additional_notes', $existing_report->additional_notes ?? '') ?></textarea>
                            <div class="form-text">Optional. Provide any context or explanations for the statistics above.</div>
                        </div>
                        
                        <!-- Validation Rules -->
                        <div class="alert alert-secondary mt-3">
                            <div class="alert-icon">
                                <i class="bi bi-calculator"></i>
                            </div>
                            <div class="alert-content">
                                <strong>Validation Rules:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Total Students = Male + Female</li>
                                    <li>Total Dropouts = Male Dropouts + Female Dropouts</li>
                                    <li>Promoted + Failed ≤ Total Students</li>
                                </ul>
                                <div id="validationMessage" class="mt-2"></div>
                            </div>
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-save"></i> Submit Statistics
                            </button>
                            <a href="<?= site_url('school/dashboard') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                    
                    <!-- Status Display -->
                    <?php if ($existing_report && $existing_report->status == 'approved'): ?>
                        <div class="alert alert-success mt-4">
                            <div class="alert-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div class="alert-content">
                                <strong>Status:</strong> Your statistics have been approved by DEO.
                            </div>
                        </div>
                    <?php elseif ($existing_report && $existing_report->status == 'rejected'): ?>
                        <div class="alert alert-danger mt-4">
                            <div class="alert-icon">
                                <i class="bi bi-x-circle"></i>
                            </div>
                            <div class="alert-content">
                                <strong>Status:</strong> Your statistics were rejected.
                                <?php if ($existing_report->review_comments): ?>
                                    <br><strong>Feedback:</strong> <?= esc($existing_report->review_comments) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php elseif ($existing_report): ?>
                        <div class="alert alert-secondary mt-4">
                            <div class="alert-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="alert-content">
                                <strong>Status:</strong> Your statistics are pending review.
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

/* Form Sections */
.form-section {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1.25rem;
    margin-bottom: 1.5rem;
}

.section-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #002868;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e9ecef;
}

.section-title i {
    margin-right: 0.5rem;
}

/* Textarea */
textarea.form-control {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.75rem;
    font-size: 0.85rem;
    line-height: 1.6;
}

textarea.form-control:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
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

/* Form Text */
.form-text {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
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
    
    .form-section {
        padding: 1rem;
    }
}
</style>

<script>
    const maleInput = document.getElementById('total_male_students');
    const femaleInput = document.getElementById('total_female_students');
    const dropoutMale = document.getElementById('dropout_male');
    const dropoutFemale = document.getElementById('dropout_female');
    const promoted = document.getElementById('total_promoted');
    const failed = document.getElementById('total_failed');
    const validationMsg = document.getElementById('validationMessage');
    
    function validateData() {
        const male = parseInt(maleInput.value) || 0;
        const female = parseInt(femaleInput.value) || 0;
        const total = male + female;
        const totalDropout = (parseInt(dropoutMale.value) || 0) + (parseInt(dropoutFemale.value) || 0);
        const totalResults = (parseInt(promoted.value) || 0) + (parseInt(failed.value) || 0);
        
        let isValid = true;
        let message = '';
        
        if (totalDropout > total) {
            message += '❌ Dropout count cannot exceed total students.<br>';
            isValid = false;
        }
        
        if (totalResults > total) {
            message += '❌ Promoted + Failed students cannot exceed total students.<br>';
            isValid = false;
        }
        
        if (isValid) {
            validationMsg.innerHTML = '<span style="color: #28a745;">✓ All validation rules passed. You can submit the form.</span>';
        } else {
            validationMsg.innerHTML = '<span style="color: #dc3545;">' + message + '</span>';
        }
        
        return isValid;
    }
    
    maleInput.addEventListener('input', validateData);
    femaleInput.addEventListener('input', validateData);
    dropoutMale.addEventListener('input', validateData);
    dropoutFemale.addEventListener('input', validateData);
    promoted.addEventListener('input', validateData);
    failed.addEventListener('input', validateData);
    
    // Form submission handler
    document.getElementById('statisticsForm').addEventListener('submit', function(e) {
        if (!validateData()) {
            e.preventDefault();
            alert('Please fix the validation errors before submitting.');
            return;
        }
        
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Submitting...';
    });
    
    // Initial validation
    validateData();
</script>

<?= $this->endSection() ?>