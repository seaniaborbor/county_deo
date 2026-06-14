<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Edit Instructor
                    </h4>
                    <span class="header-badge">ID: #<?= $instructor->id ?></span>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('school/instructors/update/' . $instructor->id) ?>" method="post" id="instructorForm">
                        <?= csrf_field() ?>
                        
                        <!-- Full Name -->
                        <div class="mb-4">
                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control <?= session('errors.full_name') ? 'is-invalid' : '' ?>" 
                                       id="full_name" name="full_name" value="<?= old('full_name', $instructor->full_name) ?>" required>
                            </div>
                            <?php if (session('errors.full_name')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.full_name') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                                <select class="form-select <?= session('errors.academic_year_id') ? 'is-invalid' : '' ?>" id="academic_year_id" name="academic_year_id" required>
                                    <option value="">Select Academic Year</option>
                                    <?php foreach ($academic_years as $year): ?>
                                        <option value="<?= $year->id ?>" <?= old('academic_year_id', $instructor->academic_year_id) == $year->id ? 'selected' : '' ?>>
                                            <?= $year->year_name ?> <?= $year->is_active ? '(Active)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (session('errors.academic_year_id')): ?>
                                    <div class="invalid-feedback d-block"><?= session('errors.academic_year_id') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="dob" class="form-label">Date of Birth</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                    <input type="date" class="form-control" id="dob" name="dob" 
                                           value="<?= old('dob', $instructor->dob) ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="position" class="form-label">Position</label>
                                <select class="form-select" id="position" name="position">
                                    <option value="">Select Position</option>
                                    <?php foreach ($positions as $position): ?>
                                        <option value="<?= $position ?>" <?= old('position', $instructor->position) == $position ? 'selected' : '' ?>>
                                            <?= $position ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="qualification" class="form-label">Qualification</label>
                                <select class="form-select" id="qualification" name="qualification">
                                    <option value="">Select Qualification</option>
                                    <?php foreach ($qualifications as $qualification): ?>
                                        <option value="<?= $qualification ?>" <?= old('qualification', $instructor->qualification) == $qualification ? 'selected' : '' ?>>
                                            <?= $qualification ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <label for="teaching_level" class="form-label">Teaching Level</label>
                                <select class="form-select" id="teaching_level" name="teaching_level">
                                    <option value="">Select Teaching Level</option>
                                    <?php foreach ($teaching_levels as $level): ?>
                                        <option value="<?= $level ?>" <?= old('teaching_level', $instructor->teaching_level) == $level ? 'selected' : '' ?>>
                                            <?= $level ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="citizen_id_number" class="form-label">Citizen ID Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                    <input type="text" class="form-control" id="citizen_id_number" name="citizen_id_number" 
                                           value="<?= old('citizen_id_number', $instructor->citizen_id_number) ?>">
                                </div>
                                <div class="form-text">Optional unique identifier</div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <label for="contact" class="form-label">Contact (Phone or Email)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="text" class="form-control <?= session('errors.contact') ? 'is-invalid' : '' ?>" 
                                       id="contact" name="contact" value="<?= old('contact', $instructor->contact ?? '') ?>">
                            </div>
                            <?php if (session('errors.contact')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.contact') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Note:</strong> All changes will be recorded in the system audit log.
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-save"></i> Update Instructor
                            </button>
                            <a href="<?= site_url('school/instructors') ?>" class="btn btn-outline-secondary">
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
document.getElementById('instructorForm')?.addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Updating...';
});
</script>

<?= $this->endSection() ?>