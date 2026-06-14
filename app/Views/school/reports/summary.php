<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-file-text"></i> School Summary Report
                    </h4>
                    <button onclick="window.print()" class="export-btn print">
                        <i class="bi bi-printer"></i> Print
                    </button>
                </div>
                <div class="card-body">
                    
                    <!-- Academic Year Filter -->
                    <div class="filter-section">
                        <form method="get" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Select Academic Year</label>
                                <select name="academic_year_id" class="form-select" onchange="this.form.submit()">
                                    <?php foreach ($academic_years as $y): ?>
                                        <option value="<?= $y->id ?>" <?= ($selected_year ?? '') == $y->id ? 'selected' : '' ?>>
                                            <?= $y->year_name ?> <?= $y->is_active ? '(Active)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                    
                    <!-- School Header -->
                    <div class="school-header">
                        <?php if ($school->logo && file_exists(FCPATH . 'assets/uploads/schools/' . $school->logo)): ?>
                            <div class="school-logo">
                                <img src="<?= base_url('assets/uploads/schools/' . $school->logo) ?>" alt="School Logo">
                            </div>
                        <?php endif; ?>
                        <div class="school-info">
                            <h2><?= esc($school->school_name) ?></h2>
                            <p class="school-address">
                                <?= esc($school->address) ?> | <?= esc($school->district) ?>, <?= esc($school->county) ?>
                            </p>
                            <p class="school-contact">
                                <strong>Principal:</strong> <?= esc($school->principal_name) ?> | 
                                <strong>Phone:</strong> <?= esc($school->phone) ?> |
                                <strong>Category:</strong> <?= esc($school->category ?? 'Others') ?>
                            </p>
                            <hr>
                            <div class="report-meta">
                                <span><i class="bi bi-calendar"></i> Academic Year: <strong><?= $academic_year ? $academic_year->year_name : 'Not Selected' ?></strong></span>
                                <span><i class="bi bi-clock"></i> Generated: <?= $generated_date ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Statistics Summary -->
                    <div class="stats-summary">
                        <div class="stat-card stat-instructors">
                            <div class="stat-card-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($instructor_count) ?></div>
                                <div class="stat-card-label">Total Instructors</div>
                            </div>
                        </div>
                        <div class="stat-card stat-students">
                            <div class="stat-card-icon">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($student_count) ?></div>
                                <div class="stat-card-label">Total Students</div>
                            </div>
                        </div>
                        <div class="stat-card stat-non-promoted">
                            <div class="stat-card-icon">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format(($student_stats['by_remark']['Failed'] ?? 0) + ($student_stats['by_remark']['Expelled'] ?? 0) + ($student_stats['by_remark']['Dropped'] ?? 0)) ?></div>
                                <div class="stat-card-label">Non-Promoted Students</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Instructors Section -->
                    <div class="report-section">
                        <div class="section-header">
                            <i class="bi bi-people"></i>
                            <h5>Instructors</h5>
                            <span class="section-count"><?= number_format($instructor_count) ?> total</span>
                        </div>
                        <div class="table-responsive">
                            <table class="report-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Qualification</th>
                                        <th>Teaching Level</th>
                                        <th>Citizen ID</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($instructors)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <i class="bi bi-people fs-4 text-muted"></i>
                                                <p class="mb-0">No instructors found for this academic year</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $counter = 1; ?>
                                        <?php foreach ($instructors as $instructor): ?>
                                            <tr>
                                                <td class="fw-semibold"><?= $counter++ ?></td>
                                                <td><?= esc($instructor->full_name) ?></td>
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
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Students Section -->
                    <div class="report-section">
                        <div class="section-header">
                            <i class="bi bi-mortarboard"></i>
                            <h5>Non-Promoted Students</h5>
                            <span class="section-count"><?= number_format($student_count) ?> total</span>
                        </div>
                        <div class="table-responsive">
                            <table class="report-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Photo</th>
                                        <th>Student Name</th>
                                        <th>Class</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($students)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <i class="bi bi-mortarboard fs-4 text-muted"></i>
                                                <p class="mb-0">No students found for this academic year</p>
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
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Official Seal -->
                    <div class="official-seal">
                        <i class="bi bi-shield-check"></i> Official School Report - <?= date('Y') ?>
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

/* School Header */
.school-header {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e9ecef;
    flex-wrap: wrap;
}

.school-logo img {
    max-height: 80px;
    border-radius: 10px;
}

.school-info {
    flex: 1;
}

.school-info h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: #002868;
    margin: 0 0 0.25rem 0;
}

.school-address {
    color: #6c757d;
    font-size: 0.85rem;
    margin: 0;
}

.school-contact {
    font-size: 0.8rem;
    margin: 0.25rem 0 0 0;
}

.report-meta {
    display: flex;
    gap: 1.5rem;
    font-size: 0.75rem;
    color: #6c757d;
    margin-top: 0.5rem;
}

.report-meta i {
    color: #BF0A30;
    margin-right: 0.25rem;
}

/* Statistics Summary */
.stats-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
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

.stat-instructors .stat-card-icon {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.stat-students .stat-card-icon {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.stat-non-promoted .stat-card-icon {
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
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

/* Report Section */
.report-section {
    margin-bottom: 2rem;
}

.section-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #e9ecef;
}

.section-header i {
    font-size: 1.2rem;
    color: #BF0A30;
}

.section-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
}

.section-count {
    margin-left: auto;
    font-size: 0.7rem;
    color: #6c757d;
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

/* Student Thumbnail */
.student-thumbnail {
    width: 35px;
    height: 35px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #e9ecef;
}

.no-photo-icon {
    width: 35px;
    height: 35px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
    font-size: 1.2rem;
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

/* Official Seal */
.official-seal {
    text-align: center;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid #e9ecef;
    font-size: 0.7rem;
    color: #6c757d;
}

.official-seal i {
    color: #BF0A30;
    margin-right: 0.25rem;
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
        border: none !important;
    }
    
    .report-table th {
        background: #f8f9fa;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .school-header {
        flex-direction: column;
        text-align: center;
    }
    
    .stats-summary {
        grid-template-columns: 1fr;
    }
    
    .report-meta {
        justify-content: center;
    }
    
    .section-header {
        flex-wrap: wrap;
    }
    
    .section-count {
        margin-left: 0;
    }
    
    .report-table {
        min-width: 700px;
    }
}
</style>

<?= $this->endSection() ?>
