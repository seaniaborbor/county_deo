<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-mortarboard"></i> <?= $report_title ?>
                    </h4>
                    <div class="export-buttons">
                        <a href="<?= site_url('admin/reports/students?format=pdf&school_id=' . ($selected_school ?? '') . '&academic_year_id=' . ($selected_year ?? '') . '&remark=' . ($selected_remark ?? '')) ?>" class="export-btn pdf">
                            <i class="bi bi-file-pdf"></i> PDF
                        </a>
                        <a href="<?= site_url('admin/reports/students?format=excel&school_id=' . ($selected_school ?? '') . '&academic_year_id=' . ($selected_year ?? '') . '&remark=' . ($selected_remark ?? '')) ?>" class="export-btn excel">
                            <i class="bi bi-file-excel"></i> Excel
                        </a>
                        <a href="<?= site_url('admin/reports/students?format=csv&school_id=' . ($selected_school ?? '') . '&academic_year_id=' . ($selected_year ?? '') . '&remark=' . ($selected_remark ?? '')) ?>" class="export-btn csv">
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
                            <div class="col-md-3">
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
                            <div class="col-md-3">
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
                            <div class="col-md-3">
                                <label class="form-label">Remark</label>
                                <select name="remark" class="form-select">
                                    <option value="">All Remarks</option>
                                    <?php foreach ($remarks as $r): ?>
                                        <option value="<?= $r ?>" <?= ($selected_remark ?? '') == $r ? 'selected' : '' ?>>
                                            <?= $r ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-filter"></i> Filter
                                </button>
                                <a href="<?= site_url('admin/reports/students') ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-repeat"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Statistics Summary -->
                    <div class="stats-summary">
                        <div class="stat-card stat-failed">
                            <div class="stat-card-icon">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_remark']['Failed'] ?? 0) ?></div>
                                <div class="stat-card-label">Failed</div>
                            </div>
                        </div>
                        <div class="stat-card stat-expelled">
                            <div class="stat-card-icon">
                                <i class="bi bi-ban"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_remark']['Expelled'] ?? 0) ?></div>
                                <div class="stat-card-label">Expelled</div>
                            </div>
                        </div>
                        <div class="stat-card stat-dropped">
                            <div class="stat-card-icon">
                                <i class="bi bi-arrow-right"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_remark']['Dropped'] ?? 0) ?></div>
                                <div class="stat-card-label">Dropped</div>
                            </div>
                        </div>
                        <div class="stat-card stat-not-promoted">
                            <div class="stat-card-icon">
                                <i class="bi bi-skip-forward"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_remark']['Not Promoted'] ?? 0) ?></div>
                                <div class="stat-card-label">Not Promoted</div>
                            </div>
                        </div>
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
                                <span><strong>School:</strong> Selected</span>
                            </div>
                        <?php endif; ?>
                        <?php if ($selected_year): ?>
                            <div class="info-item">
                                <i class="bi bi-calendar"></i>
                                <span><strong>Year:</strong> Selected</span>
                            </div>
                        <?php endif; ?>
                        <?php if ($selected_remark): ?>
                            <div class="info-item">
                                <i class="bi bi-tag"></i>
                                <span><strong>Remark:</strong> <?= esc($selected_remark) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Students Table -->
                    <div class="table-responsive">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>School</th>
                                    <th>Class</th>
                                    <th>Remark</th>
                                    <th>Academic Year</th>
                                    <th>Photo</th>
                                    <th>Status</th>
                                    <th class="no-print">Verification</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <?php $isVerified = ($student->verification_status ?? 'pending') === 'verified'; ?>
                                    <tr>
                                        <td><strong><?= esc($student->student_name) ?></strong></td>
                                        <td>
                                            <?php
                                                $school = array_filter($schools, function($s) use ($student) {
                                                    return $s->id == $student->school_id;
                                                });
                                                $school = reset($school);
                                                echo $school ? esc($school->school_name) : '<span class="text-muted">—</span>';
                                            ?>
                                        </td>
                                        <td><?= esc($student->class) ?? '<span class="text-muted">—</span>' ?></td>
                                        <td>
                                            <?php 
                                                $badgeClass = 'status-secondary';
                                                if ($student->remark == 'Failed') $badgeClass = 'status-failed';
                                                elseif ($student->remark == 'Expelled') $badgeClass = 'status-expelled';
                                                elseif ($student->remark == 'Dropped') $badgeClass = 'status-dropped';
                                            ?>
                                            <span class="status-badge <?= $badgeClass ?>"><?= $student->remark ?? 'Not Promoted' ?></span>
                                        </td>
                                        <td>
                                            <?php
                                                $year = array_filter($academic_years, function($y) use ($student) {
                                                    return $y->id == $student->academic_year_id;
                                                });
                                                $year = reset($year);
                                                echo $year ? $year->year_name : '<span class="text-muted">—</span>';
                                            ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($student->thumbnail && file_exists(FCPATH . 'assets/uploads/thumbnails/' . $student->thumbnail)): ?>
                                                <img src="<?= base_url('assets/uploads/thumbnails/' . $student->thumbnail) ?>" 
                                                     class="student-thumbnail" alt="Photo">
                                            <?php else: ?>
                                                <div class="no-photo-icon">
                                                    <i class="bi bi-person-circle"></i>
                                                </div>
                                            <?php endif; ?>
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
                                                <button type="button" class="verify-action unverify" data-url="<?= site_url('admin/reports/students/unverify/' . $student->id) ?>">
                                                    <i class="bi bi-unlock"></i> Reopen
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="verify-action verify" data-url="<?= site_url('admin/reports/students/verify/' . $student->id) ?>">
                                                    <i class="bi bi-patch-check"></i> Verify
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if (empty($students)): ?>
                        <div class="empty-report">
                            <i class="bi bi-mortarboard fs-1 text-muted"></i>
                            <p>No students found matching the criteria.</p>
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
}

.export-btn.pdf {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}
.export-btn.pdf:hover { background: #dc3545; color: white; }

.export-btn.excel {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}
.export-btn.excel:hover { background: #28a745; color: white; }

.export-btn.csv {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}
.export-btn.csv:hover { background: #17a2b8; color: white; }

.export-btn.print {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}
.export-btn.print:hover { background: #6c757d; color: white; }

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

/* Statistics Summary */
.stats-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.stat-card-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
}

.stat-failed .stat-card-icon {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.stat-expelled .stat-card-icon {
    background: rgba(52, 58, 64, 0.1);
    color: #343a40;
}

.stat-dropped .stat-card-icon {
    background: rgba(253, 126, 20, 0.1);
    color: #fd7e14;
}

.stat-not-promoted .stat-card-icon {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.stat-card-info {
    flex: 1;
}

.stat-card-number {
    font-size: 1.5rem;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
    color: #2c3e50;
    line-height: 1.2;
}

.stat-card-label {
    font-size: 0.7rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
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

/* Status Badges */
.status-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-failed {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.status-expelled {
    background: rgba(52, 58, 64, 0.1);
    color: #343a40;
}

.status-dropped {
    background: rgba(253, 126, 20, 0.1);
    color: #fd7e14;
}

.status-secondary {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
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

/* Student Thumbnail */
.student-thumbnail {
    width: 36px;
    height: 36px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #e9ecef;
}

.no-photo-icon {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
    font-size: 1.2rem;
}

/* Buttons */
.btn-primary {
    background: #002868;
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
}
.btn-primary:hover { background: #001a4d; }

.btn-outline-secondary {
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
    border: 1px solid #e9ecef;
    color: #6c757d;
}
.btn-outline-secondary:hover { background: #f8f9fa; }

/* Empty State */
.empty-report {
    text-align: center;
    padding: 3rem;
    background: #f8f9fa;
    border-radius: 12px;
    margin-top: 1rem;
}
.empty-report i { font-size: 3rem; color: #dee2e6; margin-bottom: 0.5rem; }
.empty-report p { color: #6c757d; margin: 0; }

/* Print Styles */
@media print {
    .export-buttons, .filters-section, .btn, .no-print { display: none !important; }
    .vintage-card { box-shadow: none !important; border: 1px solid #dee2e6; }
    .report-info { background: none; border: 1px solid #dee2e6; }
    .report-table th { background: #f8f9fa; }
}

/* Responsive */
@media (max-width: 992px) {
    .stats-summary { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .vintage-card-header { flex-direction: column; align-items: flex-start; }
    .export-buttons { width: 100%; justify-content: flex-start; }
    .stats-summary { grid-template-columns: 1fr; }
    .report-info { flex-direction: column; gap: 0.5rem; }
    .report-table { min-width: 700px; }
}
</style>

<script>
document.querySelectorAll('.verify-action').forEach(button => {
    button.addEventListener('click', function() {
        const isReopen = this.classList.contains('unverify');
        const message = isReopen
            ? 'Reopen this verified student for school edits?'
            : 'Verify this student and lock school edits?';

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
