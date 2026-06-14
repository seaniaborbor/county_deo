<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Edit Academic Year
                    </h4>
                    <span class="header-badge">Year ID: #<?= $year->id ?></span>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('admin/academic-years/update/' . $year->id) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-4">
                            <label for="year_name" class="form-label">Year Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= session('errors.year_name') ? 'is-invalid' : '' ?>" 
                                   id="year_name" name="year_name" placeholder="e.g., 2024-2025" 
                                   value="<?= old('year_name', $year->year_name) ?>" required>
                            <div class="form-text">Format: YYYY-YYYY (e.g., 2024-2025)</div>
                            <?php if (session('errors.year_name')): ?>
                                <div class="invalid-feedback"><?= session('errors.year_name') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control <?= session('errors.start_date') ? 'is-invalid' : '' ?>" 
                                       id="start_date" name="start_date" value="<?= old('start_date', $year->start_date) ?>" required>
                                <?php if (session('errors.start_date')): ?>
                                    <div class="invalid-feedback"><?= session('errors.start_date') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control <?= session('errors.end_date') ? 'is-invalid' : '' ?>" 
                                       id="end_date" name="end_date" value="<?= old('end_date', $year->end_date) ?>" required>
                                <?php if (session('errors.end_date')): ?>
                                    <div class="invalid-feedback"><?= session('errors.end_date') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Date Range Notice:</strong> The end date must be after the start date. Current duration: 
                            <?php
                                $start = new DateTime($year->start_date);
                                $end = new DateTime($year->end_date);
                                $diff = $start->diff($end);
                                echo $diff->days . ' days';
                            ?>
                        </div>
                        
                        <div class="form-check mt-4">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" 
                                   <?= ($year->is_active || old('is_active')) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_active">
                                <i class="bi bi-check-circle"></i> Activate this academic year
                            </label>
                            <div class="form-text">If activated, all other academic years will be automatically deactivated.</div>
                        </div>
                        
                        <?php if ($year->is_active): ?>
                            <div class="alert alert-warning mt-3">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Warning:</strong> This is currently the active academic year. Deactivating it will leave no active year unless you activate another one.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning mt-3 <?= old('is_active') ? '' : 'd-none' ?>" id="activationWarning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Warning:</strong> Activating this year will deactivate all other academic years.
                            </div>
                        <?php endif; ?>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Academic Year
                            </button>
                            <a href="<?= site_url('admin/academic-years') ?>" class="btn btn-outline-secondary">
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

/* Checkbox */
.form-check {
    margin-bottom: 0.5rem;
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

/* Alerts */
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

<script>
// Show/hide activation warning based on checkbox (only for inactive years)
<?php if (!$year->is_active): ?>
document.getElementById('is_active').addEventListener('change', function() {
    const warning = document.getElementById('activationWarning');
    if (this.checked) {
        warning.classList.remove('d-none');
    } else {
        warning.classList.add('d-none');
    }
});
<?php endif; ?>
</script>

<?= $this->endSection() ?>