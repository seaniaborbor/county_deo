<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Edit Student
                    </h4>
                    <span class="header-badge">ID: #<?= $student->id ?></span>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('school/students/update/' . $student->id) ?>" method="post" id="studentForm">
                        <?= csrf_field() ?>
                        
                        <!-- Student Name -->
                        <div class="mb-4">
                            <label for="student_name" class="form-label">Student Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control <?= session('errors.student_name') ? 'is-invalid' : '' ?>" 
                                       id="student_name" name="student_name" value="<?= old('student_name', $student->student_name) ?>" required>
                            </div>
                            <?php if (session('errors.student_name')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.student_name') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                                <select class="form-select <?= session('errors.academic_year_id') ? 'is-invalid' : '' ?>" id="academic_year_id" name="academic_year_id" required>
                                    <option value="">Select Academic Year</option>
                                    <?php foreach ($academic_years as $year): ?>
                                        <option value="<?= $year->id ?>" <?= old('academic_year_id', $student->academic_year_id) == $year->id ? 'selected' : '' ?>>
                                            <?= $year->year_name ?> <?= $year->is_active ? '(Active)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (session('errors.academic_year_id')): ?>
                                    <div class="invalid-feedback d-block"><?= session('errors.academic_year_id') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="class" class="form-label">Class</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-bookmark"></i></span>
                                    <input type="text" class="form-control" id="class" name="class" 
                                           value="<?= old('class', $student->class) ?>" placeholder="e.g., Grade 10, Form 3">
                                </div>
                                <div class="form-text">The class/grade the student was in</div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <label for="remark" class="form-label">Remark (Status)</label>
                            <select class="form-select" id="remark" name="remark">
                                <option value="">Select Remark</option>
                                <?php foreach ($remarks as $remark): ?>
                                    <option value="<?= $remark ?>" <?= old('remark', $student->remark) == $remark ? 'selected' : '' ?>>
                                        <?= $remark ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Reason for non-promotion</div>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Note:</strong> Changes to student records are logged in the audit trail for accountability.
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-save"></i> Update Student
                            </button>
                            <a href="<?= site_url('school/students') ?>" class="btn btn-outline-secondary">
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
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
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

.form-control:first-child, .form-select:first-child {
    border-radius: 8px;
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

/* Invalid Feedback */
.invalid-feedback {
    font-size: 0.7rem;
    margin-top: 0.25rem;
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

<script>
// Form submission handler with loading state
document.getElementById('studentForm')?.addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Updating...';
});
</script>

<?= $this->endSection() ?>