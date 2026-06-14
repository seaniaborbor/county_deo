<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-mortarboard"></i> Students Report (Non-Promoted)
                    </h4>
                    <button onclick="window.print()" class="export-btn print">
                        <i class="bi bi-printer"></i> Print
                    </button>
                </div>
                <div class="card-body">
                    
                    <!-- Filter Section -->
                    <div class="filter-section">
                        <form method="get" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Academic Year</label>
                                <select name="academic_year_id" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Years</option>
                                    <?php foreach ($academic_years as $year): ?>
                                        <option value="<?= $year->id ?>" <?= ($selected_year ?? '') == $year->id ? 'selected' : '' ?>>
                                            <?= $year->year_name ?> <?= $year->is_active ? '(Active)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Remark</label>
                                <select name="remark" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Remarks</option>
                                    <?php foreach ($remarks as $r): ?>
                                        <option value="<?= $r ?>" <?= ($selected_remark ?? '') == $r ? 'selected' : '' ?>>
                                            <?= $r ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Statistics Summary -->
                    <div class="stats-summary">
                        <div class="stat-card stat-total">
                            <div class="stat-card-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['total'] ?? 0) ?></div>
                                <div class="stat-card-label">Total Students</div>
                            </div>
                        </div>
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
                                <i class="bi bi-arrow-right-circle"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_remark']['Dropped'] ?? 0) ?></div>
                                <div class="stat-card-label">Dropped</div>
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
                            <span><strong>Total Records:</strong> <?= number_format(count($students)) ?></span>
                        </div>
                        <?php if ($academic_year): ?>
                            <div class="info-item">
                                <i class="bi bi-calendar-check"></i>
                                <span><strong>Academic Year:</strong> <?= $academic_year->year_name ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($remark): ?>
                            <div class="info-item">
                                <i class="bi bi-tag"></i>
                                <span><strong>Filter:</strong> <?= esc($remark) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Students Table -->
                    <div class="table-responsive">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Photo</th>
                                    <th>Student Name</th>
                                    <th>Class</th>
                                    <th>Remark</th>
                                    <th>Academic Year</th>
                                </table>
                            </thead>
                            <tbody>
                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="bi bi-mortarboard fs-1 text-muted"></i>
                                            <p class="mt-2 mb-0">No students found</p>
                                            <p class="small text-muted">Try changing the academic year or remark filter</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $counter = 1; ?>
                                    <?php foreach ($students as $student): ?>
                                        <tr class="remark-<?= strtolower($student->remark ?? 'not-promoted') ?>">
                                            <td class="fw-semibold"><?= $counter++ ?></td>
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
                                            <td><strong><?= esc($student->student_name) ?></strong></td>
                                            <td><?= esc($student->class) ?? '<span class="text-muted">—</span>' ?></td>
                                            <td>
                                                <?php 
                                                    $badgeClass = 'remark-secondary';
                                                    if ($student->remark == 'Failed') $badgeClass = 'remark-failed';
                                                    elseif ($student->remark == 'Expelled') $badgeClass = 'remark-expelled';
                                                    elseif ($student->remark == 'Dropped') $badgeClass = 'remark-dropped';
                                                    elseif ($student->remark == 'Not Promoted') $badgeClass = 'remark-not-promoted';
                                                ?>
                                                <span class="remark-badge <?= $badgeClass ?>">
                                                    <?= $student->remark ?? 'Not Promoted' ?>
                                                </span>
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
                                        <tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Export Button */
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
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.export-btn:hover {
    background: #6c757d;
    color: white;
}

/* Filter Section */
.filter-section {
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
    border-radius: 16px;
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
}

.stat-card-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.stat-total .stat-card-icon {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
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

/* Row styling based on remark */
tr.remark-failed {
    border-left: 3px solid #dc3545;
}

tr.remark-expelled {
    border-left: 3px solid #343a40;
}

tr.remark-dropped {
    border-left: 3px solid #fd7e14;
}

/* Student Thumbnail */
.student-thumbnail {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #e9ecef;
}

.no-photo-icon {
    width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
    font-size: 1.3rem;
}

/* Remark Badges */
.remark-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.remark-failed {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.remark-expelled {
    background: rgba(52, 58, 64, 0.1);
    color: #343a40;
}

.remark-dropped {
    background: rgba(253, 126, 20, 0.1);
    color: #fd7e14;
}

.remark-not-promoted {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.remark-secondary {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

/* Empty State */
.text-center.py-5 {
    background: #f8f9fa;
    border-radius: 12px;
}

/* Print Styles */
@media print {
    .export-btn,
    .filter-section,
    .vintage-card-header .export-btn,
    .btn {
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
@media (max-width: 992px) {
    .stats-summary {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .vintage-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .stats-summary {
        grid-template-columns: 1fr;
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

<?= $this->endSection() ?>