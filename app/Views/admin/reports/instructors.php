<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-people"></i> <?= $report_title ?>
                    </h4>
                    <div class="export-buttons">
                        <a href="<?= site_url('admin/reports/instructors?format=pdf&school_id=' . ($selected_school ?? '') . '&academic_year_id=' . ($selected_year ?? '')) ?>" class="export-btn pdf">
                            <i class="bi bi-file-pdf"></i> PDF
                        </a>
                        <a href="<?= site_url('admin/reports/instructors?format=excel&school_id=' . ($selected_school ?? '') . '&academic_year_id=' . ($selected_year ?? '')) ?>" class="export-btn excel">
                            <i class="bi bi-file-excel"></i> Excel
                        </a>
                        <a href="<?= site_url('admin/reports/instructors?format=csv&school_id=' . ($selected_school ?? '') . '&academic_year_id=' . ($selected_year ?? '')) ?>" class="export-btn csv">
                            <i class="bi bi-file-text"></i> CSV
                        </a>
                        <button onclick="window.print()" class="export-btn print">
                            <i class="bi bi-printer"></i> Print
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    
                    <!-- Filters -->
                    <div class="filters-section">
                        <form method="get" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">School</label>
                                <select name="school_id" class="form-select">
                                    <option value="">All Schools</option>
                                    <?php foreach ($schools as $s): ?>
                                        <option value="<?= $s->id ?>" <?= ($selected_school ?? '') == $s->id ? 'selected' : '' ?>>
                                            <?= esc($s->school_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Academic Year</label>
                                <select name="academic_year_id" class="form-select">
                                    <option value="">All Years</option>
                                    <?php foreach ($academic_years as $y): ?>
                                        <option value="<?= $y->id ?>" <?= ($selected_year ?? '') == $y->id ? 'selected' : '' ?>>
                                            <?= $y->year_name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-filter"></i> Filter
                                </button>
                                <a href="<?= site_url('admin/reports/instructors') ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-repeat"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Report Info -->
                    <div class="report-info">
                        <div class="info-item">
                            <i class="bi bi-calendar"></i>
                            <span><strong>Generated:</strong> <?= $generated_date ?></span>
                        </div>
                        <div class="info-item">
                            <i class="bi bi-database"></i>
                            <span><strong>Total Records:</strong> <?= number_format($total_records) ?></span>
                        </div>
                        <?php if ($selected_school): ?>
                            <div class="info-item">
                                <i class="bi bi-building"></i>
                                <span><strong>School:</strong> <?= esc($schools[array_search($selected_school, array_column($schools, 'id'))]->school_name ?? 'Selected') ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($selected_year): ?>
                            <div class="info-item">
                                <i class="bi bi-calendar"></i>
                                <span><strong>Year:</strong> <?= $academic_years[array_search($selected_year, array_column($academic_years, 'id'))]->year_name ?? 'Selected' ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Instructors Table -->
                    <div class="table-responsive">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>School</th>
                                    <th>Position</th>
                                    <th>Qualification</th>
                                    <th>Teaching Level</th>
                                    <th>Citizen ID</th>
                                    <th>Academic Year</th>
                                    <th>Status</th>
                                    <th class="no-print">Verification</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($instructors as $instructor): ?>
                                    <?php $isVerified = ($instructor->verification_status ?? 'pending') === 'verified'; ?>
                                    <tr>
                                        <td><strong><?= esc($instructor->full_name) ?></strong></td>
                                        <td>
                                            <?php
                                                $school = array_filter($schools, function($s) use ($instructor) {
                                                    return $s->id == $instructor->school_id;
                                                });
                                                $school = reset($school);
                                                echo $school ? esc($school->school_name) : '<span class="text-muted">—</span>';
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($instructor->position): ?>
                                                <span class="position-badge"><?= esc($instructor->position) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $instructor->qualification ?? '<span class="text-muted">—</span>' ?></td>
                                        <td><?= $instructor->teaching_level ?? '<span class="text-muted">—</span>' ?></td>
                                        <td><?= esc($instructor->citizen_id_number) ?? '<span class="text-muted">—</span>' ?></td>
                                        <td>
                                            <?php
                                                $year = array_filter($academic_years, function($y) use ($instructor) {
                                                    return $y->id == $instructor->academic_year_id;
                                                });
                                                $year = reset($year);
                                                echo $year ? $year->year_name : '<span class="text-muted">—</span>';
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($isVerified): ?>
                                                <span class="verification-badge verified"><i class="bi bi-patch-check"></i> Verified</span>
                                            <?php else: ?>
                                                <span class="verification-badge pending"><i class="bi bi-clock"></i> Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="no-print">
                                            <?php if ($isVerified): ?>
                                                <button type="button" class="verify-action unverify" data-url="<?= site_url('admin/reports/instructors/unverify/' . $instructor->id) ?>">
                                                    <i class="bi bi-unlock"></i> Reopen
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="verify-action verify" data-url="<?= site_url('admin/reports/instructors/verify/' . $instructor->id) ?>">
                                                    <i class="bi bi-patch-check"></i> Verify
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if (empty($instructors)): ?>
                        <div class="empty-report">
                            <i class="bi bi-people fs-1 text-muted"></i>
                            <p>No instructors found matching the criteria.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Export Buttons */
.export-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.export-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 0.75rem;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
}

.export-btn.pdf {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.export-btn.pdf:hover {
    background: #dc3545;
    color: white;
}

.export-btn.excel {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.export-btn.excel:hover {
    background: #28a745;
    color: white;
}

.export-btn.csv {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.export-btn.csv:hover {
    background: #17a2b8;
    color: white;
}

.export-btn.print {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.export-btn.print:hover {
    background: #6c757d;
    color: white;
}

/* Filters Section */
.filters-section {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.form-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.form-select {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-select:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
}

/* Report Info */
.report-info {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1rem;
    display: flex;
    gap: 2rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
}

.info-item i {
    color: #002868;
    font-size: 1rem;
}

/* Report Table */
.report-table {
    width: 100%;
    border-collapse: collapse;
}

.report-table th {
    background: #f8f9fa;
    padding: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.report-table td {
    padding: 0.75rem;
    font-size: 0.85rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.report-table tr:hover {
    background: #f8f9fa;
}

/* Position Badge */
.position-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 500;
    background: #e9ecef;
    color: #495057;
}

.verification-badge,
.verify-action {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    white-space: nowrap;
}

.verification-badge {
    padding: 0.2rem 0.6rem;
}

.verification-badge.verified {
    background: rgba(40, 167, 69, 0.12);
    color: #198754;
}

.verification-badge.pending {
    background: rgba(108, 117, 125, 0.12);
    color: #6c757d;
}

.verify-action {
    border: none;
    padding: 0.3rem 0.65rem;
    cursor: pointer;
}

.verify-action.verify {
    background: #198754;
    color: white;
}

.verify-action.unverify {
    background: #6c757d;
    color: white;
}

/* Empty State */
.empty-report {
    text-align: center;
    padding: 3rem;
    background: #f8f9fa;
    border-radius: 12px;
    margin-top: 1rem;
}

.empty-report i {
    font-size: 3rem;
    color: #dee2e6;
    margin-bottom: 0.5rem;
}

.empty-report p {
    color: #6c757d;
    margin: 0;
}

/* Buttons */
.btn-primary {
    background: #002868;
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
}

.btn-primary:hover {
    background: #001a4d;
}

.btn-outline-secondary {
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
    border: 1px solid #e9ecef;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background: #f8f9fa;
    border-color: #dee2e6;
}

/* Print Styles */
@media print {
    .export-buttons,
    .filters-section,
    .vintage-card-header .export-buttons,
    .btn,
    .no-print {
        display: none !important;
    }
    
    .vintage-card {
        box-shadow: none !important;
        border: 1px solid #dee2e6;
    }
    
    .report-info {
        background: none;
        border: 1px solid #dee2e6;
    }
    
    .report-table th {
        background: #f8f9fa;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .vintage-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .export-buttons {
        width: 100%;
        justify-content: flex-start;
    }
    
    .filters-section .row > div {
        margin-bottom: 0.5rem;
    }
    
    .report-info {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .report-table {
        min-width: 700px;
    }
}
</style>

<script>
document.querySelectorAll('.verify-action').forEach(button => {
    button.addEventListener('click', function() {
        const isReopen = this.classList.contains('unverify');
        const message = isReopen
            ? 'Reopen this verified instructor for school edits?'
            : 'Verify this instructor and lock school edits?';

        if (!confirm(message)) {
            return;
        }

        this.disabled = true;

        fetch(this.dataset.url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message);
                this.disabled = false;
            }
        })
        .catch(() => {
            alert('Verification request failed.');
            this.disabled = false;
        });
    });
});
</script>

<?= $this->endSection() ?>
