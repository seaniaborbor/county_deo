<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8">
            <!-- Accordion Sections -->
            <div class="vintage-card mt-4">
                <div class="vintage-card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-building"></i> School Details
                    </h4>
                </div>
                <div class="card-body p-0">
                    <div class="accordion-custom" id="schoolAccordion">
                        
                        <!-- Current Year Information -->
                        <div class="accordion-item-custom">
                            <div class="accordion-header-custom" data-bs-toggle="collapse" data-bs-target="#collapseCurrent" aria-expanded="true">
                                <div class="header-icon">
                                    <i class="bi bi-calendar-check"></i>
                                </div>
                                <div class="header-title">Current Academic Year</div>
                                <div class="header-badge">
                                    <?php if ($active_year = get_current_academic_year()): ?>
                                        <?= $active_year->year_name ?>
                                    <?php else: ?>
                                        Not Set
                                    <?php endif; ?>
                                </div>
                                <i class="bi bi-chevron-down header-arrow"></i>
                            </div>
                            <div id="collapseCurrent" class="accordion-collapse-custom show" data-bs-parent="#schoolAccordion">
                                <div class="accordion-body-custom">
                                    <?php $activeYear = get_current_academic_year(); ?>
                                    <?php if ($activeYear): ?>
                                        <div class="info-grid">
                                            <div class="info-row">
                                                <span class="info-label">Year Name:</span>
                                                <span class="info-value"><?= $activeYear->year_name ?></span>
                                            </div>
                                            <div class="info-row">
                                                <span class="info-label">Start Date:</span>
                                                <span class="info-value"><?= date('d M Y', strtotime($activeYear->start_date)) ?></span>
                                            </div>
                                            <div class="info-row">
                                                <span class="info-label">End Date:</span>
                                                <span class="info-value"><?= date('d M Y', strtotime($activeYear->end_date)) ?></span>
                                            </div>
                                            <div class="info-row">
                                                <span class="info-label">Duration:</span>
                                                <span class="info-value">
                                                    <?php
                                                    $start = new DateTime($activeYear->start_date);
                                                    $end = new DateTime($activeYear->end_date);
                                                    $diff = $start->diff($end);
                                                    echo $diff->days . ' days';
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center text-muted py-3">No active academic year set.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Instructors Section -->
                        <div class="accordion-item-custom">
                            <div class="accordion-header-custom collapsed" data-bs-toggle="collapse" data-bs-target="#collapseInstructors" aria-expanded="false">
                                <div class="header-icon">
                                    <i class="bi bi-people"></i>
                                </div>
                                <div class="header-title">Instructors</div>
                                <div class="header-badge"><?= number_format($instructor_count) ?> total</div>
                                <i class="bi bi-chevron-down header-arrow"></i>
                            </div>
                            <div id="collapseInstructors" class="accordion-collapse-custom" data-bs-parent="#schoolAccordion">
                                <div class="accordion-body-custom">
                                    <?php if ($instructor_count > 0): ?>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Position</th>
                                                        <th>Qualification</th>
                                                    </td>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $instructorModel = model('App\Models\InstructorModel');
                                                    $instructors = $instructorModel->where('school_id', $school->id)->limit(10)->findAll();
                                                    ?>
                                                    <?php foreach ($instructors as $instructor): ?>
                                                        <tr>
                                                            <td><?= esc($instructor->full_name) ?></td>
                                                            <td><?= $instructor->position ?? 'N/A' ?></td>
                                                            <td><?= $instructor->qualification ?? 'N/A' ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <?php if ($instructor_count > 10): ?>
                                            <div class="text-center mt-2">
                                                <small class="text-muted">+ <?= ($instructor_count - 10) ?> more instructors</small>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="text-center text-muted py-3">No instructors registered for this school.</div>
                                    <?php endif; ?>
                                    <div class="text-end mt-2">
                                        <a href="<?= site_url('admin/schools/instructors/' . $school->id) ?>" class="btn btn-sm btn-outline-primary">View All Instructors →</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Students Section -->
                        <div class="accordion-item-custom">
                            <div class="accordion-header-custom collapsed" data-bs-toggle="collapse" data-bs-target="#collapseStudents" aria-expanded="false">
                                <div class="header-icon">
                                    <i class="bi bi-mortarboard"></i>
                                </div>
                                <div class="header-title">Students (Non-Promoted)</div>
                                <div class="header-badge"><?= number_format($student_count) ?> total</div>
                                <i class="bi bi-chevron-down header-arrow"></i>
                            </div>
                            <div id="collapseStudents" class="accordion-collapse-custom" data-bs-parent="#schoolAccordion">
                                <div class="accordion-body-custom">
                                    <?php if ($student_count > 0): ?>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Student Name</th>
                                                        <th>Class</th>
                                                        <th>Remark</th>
                                                        <th>Photo</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $studentModel = model('App\Models\StudentModel');
                                                    $students = $studentModel->where('school_id', $school->id)->limit(10)->findAll();
                                                    ?>
                                                    <?php foreach ($students as $student): ?>
                                                        <tr>
                                                            <td><?= esc($student->student_name) ?></td>
                                                            <td><?= $student->class ?? 'N/A' ?></td>
                                                            <td>
                                                                <span class="badge bg-<?= $student->remark == 'Failed' ? 'danger' : ($student->remark == 'Expelled' ? 'dark' : 'warning') ?>">
                                                                    <?= $student->remark ?? 'Not Promoted' ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <?php if ($student->thumbnail && file_exists(FCPATH . 'assets/uploads/thumbnails/' . $student->thumbnail)): ?>
                                                                    <img src="<?= base_url('assets/uploads/thumbnails/' . $student->thumbnail) ?>" style="width: 30px; height: 30px; object-fit: cover; border-radius: 50%;">
                                                                <?php else: ?>
                                                                    <i class="bi bi-person-circle text-secondary"></i>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <?php if ($student_count > 10): ?>
                                            <div class="text-center mt-2">
                                                <small class="text-muted">+ <?= ($student_count - 10) ?> more students</small>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="text-center text-muted py-3">No non-promoted students recorded for this school.</div>
                                    <?php endif; ?>
                                    <div class="text-end mt-2">
                                        <a href="<?= site_url('admin/schools/students/' . $school->id) ?>" class="btn btn-sm btn-outline-primary">View All Students →</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Statistics Reports Section -->
                        <div class="accordion-item-custom">
                            <div class="accordion-header-custom collapsed" data-bs-toggle="collapse" data-bs-target="#collapseStats" aria-expanded="false">
                                <div class="header-icon">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <div class="header-title">Annual Statistics Reports</div>
                                <div class="header-badge">
                                    <?php 
                                    $reportModel = model('App\Models\SchoolReportModel');
                                    $reportCount = $reportModel->where('school_id', $school->id)->countAllResults();
                                    echo number_format($reportCount) . ' reports';
                                    ?>
                                </div>
                                <i class="bi bi-chevron-down header-arrow"></i>
                            </div>
                            <div id="collapseStats" class="accordion-collapse-custom" data-bs-parent="#schoolAccordion">
                                <div class="accordion-body-custom">
                                    <?php 
                                    $reports = $reportModel->where('school_id', $school->id)->orderBy('submission_date', 'DESC')->findAll();
                                    ?>
                                    <?php if (!empty($reports)): ?>
                                        <?php foreach ($reports as $report): ?>
                                            <div class="report-item">
                                                <div class="report-header">
                                                    <div class="report-year">
                                                        <i class="bi bi-calendar"></i> 
                                                        <?php 
                                                        $yearModel = model('App\Models\AcademicYearModel');
                                                        $year = $yearModel->find($report->academic_year_id);
                                                        echo $year ? $year->year_name : 'N/A';
                                                        ?>
                                                    </div>
                                                    <div class="report-status">
                                                        <?php if ($report->status == 'approved'): ?>
                                                            <span class="badge bg-success">Approved</span>
                                                        <?php elseif ($report->status == 'rejected'): ?>
                                                            <span class="badge bg-danger">Rejected</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-warning">Pending</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="report-stats">
                                                    <div class="stat-mini">
                                                        <span class="stat-label">Male:</span>
                                                        <span class="stat-value"><?= number_format($report->total_male_students) ?></span>
                                                    </div>
                                                    <div class="stat-mini">
                                                        <span class="stat-label">Female:</span>
                                                        <span class="stat-value"><?= number_format($report->total_female_students) ?></span>
                                                    </div>
                                                    <div class="stat-mini">
                                                        <span class="stat-label">Dropouts:</span>
                                                        <span class="stat-value"><?= number_format($report->total_dropout) ?></span>
                                                    </div>
                                                    <div class="stat-mini">
                                                        <span class="stat-label">Promoted:</span>
                                                        <span class="stat-value"><?= number_format($report->total_promoted) ?></span>
                                                    </div>
                                                </div>
                                                <?php if ($report->additional_notes): ?>
                                                    <div class="report-notes mt-2">
                                                        <small class="text-muted"><?= substr(esc($report->additional_notes), 0, 100) ?>...</small>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="text-center text-muted py-3">No annual statistics reports submitted.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Registration Permit Section -->
                        <div class="accordion-item-custom">
                            <div class="accordion-header-custom collapsed" data-bs-toggle="collapse" data-bs-target="#collapsePermit" aria-expanded="false">
                                <div class="header-icon">
                                    <i class="bi bi-file-pdf"></i>
                                </div>
                                <div class="header-title">Registration Permit</div>
                                <div class="header-badge">
                                    <?php 
                                    $permitModel = model('App\Models\RegistrationPermitModel');
                                    $permit = $permitModel->where('school_id', $school->id)->orderBy('created_at', 'DESC')->first();
                                    ?>
                                    <?php if ($permit): ?>
                                        <?= date('M Y', strtotime($permit->created_at)) ?>
                                    <?php else: ?>
                                        Not Submitted
                                    <?php endif; ?>
                                </div>
                                <i class="bi bi-chevron-down header-arrow"></i>
                            </div>
                            <div id="collapsePermit" class="accordion-collapse-custom" data-bs-parent="#schoolAccordion">
                                <div class="accordion-body-custom">
                                    <?php if ($permit): ?>
                                        <div class="permit-info">
                                            <div class="permit-file">
                                                <i class="bi bi-file-pdf-fill"></i>
                                                <a href="<?= base_url('assets/uploads/permits/' . $permit->permit_file) ?>" target="_blank" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-eye"></i> View Permit PDF
                                                </a>
                                            </div>
                                            <div class="permit-meta">
                                                <div class="meta-item">
                                                    <span class="meta-label">Original Name:</span>
                                                    <span class="meta-value"><?= esc($permit->permit_original_name) ?></span>
                                                </div>
                                                <div class="meta-item">
                                                    <span class="meta-label">Submitted:</span>
                                                    <span class="meta-value"><?= date('d M Y', strtotime($permit->created_at)) ?></span>
                                                </div>
                                                <div class="meta-item">
                                                    <span class="meta-label">Status:</span>
                                                    <span class="meta-value">
                                                        <?php if ($permit->status == 'approved'): ?>
                                                            <span class="badge bg-success">Approved</span>
                                                        <?php elseif ($permit->status == 'rejected'): ?>
                                                            <span class="badge bg-danger">Rejected</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-warning">Pending</span>
                                                        <?php endif; ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="permit-description mt-3">
                                                <strong>Description:</strong>
                                                <p class="mt-1"><?= nl2br(esc($permit->description)) ?></p>
                                            </div>
                                            <?php if ($permit->review_comments): ?>
                                                <div class="permit-feedback mt-3">
                                                    <strong>Feedback:</strong>
                                                    <p class="mt-1 text-danger"><?= nl2br(esc($permit->review_comments)) ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-center text-muted py-3">No registration permit submitted for this school.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Summary Card - Right Column -->
        <div class="col-md-4">
            <div class="summary-card mt-4">
                <div class="summary-header">
                    <?php if ($school->logo && file_exists(FCPATH . 'assets/uploads/schools/' . $school->logo)): ?>
                        <img src="<?= base_url('assets/uploads/schools/' . $school->logo) ?>" alt="School Logo" class="summary-logo">
                    <?php else: ?>
                        <div class="summary-logo-placeholder">
                            <i class="bi bi-building"></i>
                        </div>
                    <?php endif; ?>
                    <h3 class="summary-title"><?= esc($school->school_name) ?></h3>
                    <div class="summary-status">
                        <?php if ($school->status == 'approved'): ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Approved</span>
                        <?php elseif ($school->status == 'pending'): ?>
                            <span class="badge bg-warning"><i class="bi bi-clock"></i> Pending</span>
                        <?php else: ?>
                            <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Suspended</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="summary-body">
                    <div class="summary-section">
                        <div class="summary-section-title">
                            <i class="bi bi-info-circle"></i> School Information
                        </div>
                        <div class="summary-info-list">
                            <div class="summary-info-item">
                                <span class="info-label">Type:</span>
                                <span class="info-value"><?= $school->school_type ?></span>
                            </div>
                            <div class="summary-info-item">
                                <span class="info-label">Category:</span>
                                <span class="info-value"><?= esc($school->category ?? 'Others') ?></span>
                            </div>
                            <div class="summary-info-item">
                                <span class="info-label">Principal:</span>
                                <span class="info-value"><?= esc($school->principal_name) ?: '—' ?></span>
                            </div>
                            <div class="summary-info-item">
                                <span class="info-label">Phone:</span>
                                <span class="info-value"><?= esc($school->phone) ?: '—' ?></span>
                            </div>
                            <div class="summary-info-item">
                                <span class="info-label">Email:</span>
                                <span class="info-value"><?= esc($school->email) ?: '—' ?></span>
                            </div>
                            <div class="summary-info-item">
                                <span class="info-label">Address:</span>
                                <span class="info-value"><?= esc($school->address) ?: '—' ?></span>
                            </div>
                            <div class="summary-info-item">
                                <span class="info-label">Location:</span>
                                <span class="info-value"><?= esc($school->county) ?: '—' ?>, <?= esc($school->district) ?: '—' ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="summary-section">
                        <div class="summary-section-title">
                            <i class="bi bi-calendar"></i> Registration Details
                        </div>
                        <div class="summary-info-list">
                            <div class="summary-info-item">
                                <span class="info-label">Registered:</span>
                                <span class="info-value"><?= date('d M Y', strtotime($school->created_at)) ?></span>
                            </div>
                            <div class="summary-info-item">
                                <span class="info-label">Last Updated:</span>
                                <span class="info-value"><?= date('d M Y', strtotime($school->updated_at)) ?></span>
                            </div>
                            <?php if ($approver): ?>
                                <div class="summary-info-item">
                                    <span class="info-label">Approved By:</span>
                                    <span class="info-value"><?= esc($approver->username) ?></span>
                                </div>
                                <div class="summary-info-item">
                                    <span class="info-label">Approved On:</span>
                                    <span class="info-value"><?= date('d M Y', strtotime($school->approved_at)) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="summary-stats">
                        <div class="stat-circle stat-instructors">
                            <div class="stat-number"><?= number_format($instructor_count) ?></div>
                            <div class="stat-label">Instructors</div>
                        </div>
                        <div class="stat-circle stat-students">
                            <div class="stat-number"><?= number_format($student_count) ?></div>
                            <div class="stat-label">Non-Promoted<br>Students</div>
                        </div>
                    </div>
                </div>
                
                <div class="summary-footer">
                    <a href="<?= site_url('admin/schools/edit/' . $school->id) ?>" class="btn btn-primary w-100">
                        <i class="bi bi-pencil"></i> Edit School
                    </a>
                    <a href="<?= site_url('admin/schools') ?>" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Accordion Custom */
.accordion-custom {
    border-radius: 12px;
    overflow: hidden;
}

.accordion-item-custom {
    border-bottom: 1px solid #e9ecef;
}

.accordion-item-custom:last-child {
    border-bottom: none;
}

.accordion-header-custom {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.25rem;
    background: white;
    cursor: pointer;
    transition: background 0.2s ease;
}

.accordion-header-custom:hover {
    background: #f8f9fa;
}

.accordion-header-custom .header-icon {
    width: 36px;
    height: 36px;
    background: #f8f9fa;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #002868;
    font-size: 1.1rem;
}

.accordion-header-custom .header-title {
    flex: 1;
    font-weight: 600;
    color: #2c3e50;
}

.accordion-header-custom .header-badge {
    background: #e9ecef;
    padding: 0.2rem 0.6rem;
    border-radius: 20px;
    font-size: 0.7rem;
    color: #6c757d;
}

.accordion-header-custom .header-arrow {
    color: #adb5bd;
    transition: transform 0.2s ease;
}

.accordion-header-custom:not(.collapsed) .header-arrow {
    transform: rotate(180deg);
}

.accordion-collapse-custom {
    transition: all 0.2s ease;
}

.accordion-body-custom {
    padding: 1.25rem;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

/* Info Grid */
.info-grid {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e9ecef;
}

.info-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.info-label {
    font-weight: 600;
    color: #6c757d;
    font-size: 0.8rem;
}

.info-value {
    color: #2c3e50;
    font-size: 0.85rem;
}

/* Report Item */
.report-item {
    background: white;
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 0.75rem;
    border: 1px solid #e9ecef;
}

.report-item:last-child {
    margin-bottom: 0;
}

.report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.report-year {
    font-weight: 600;
    color: #002868;
}

.report-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.5rem;
}

.stat-mini {
    text-align: center;
}

.stat-mini .stat-label {
    font-size: 0.65rem;
    color: #6c757d;
    display: block;
}

.stat-mini .stat-value {
    font-size: 0.85rem;
    font-weight: 600;
    color: #2c3e50;
}

.report-notes {
    padding-top: 0.5rem;
    border-top: 1px solid #e9ecef;
}

/* Permit Info */
.permit-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.permit-file {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem;
    background: white;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.permit-file i {
    font-size: 2rem;
    color: #dc3545;
}

.permit-meta {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
}

.meta-item {
    display: flex;
    flex-direction: column;
}

.meta-label {
    font-size: 0.65rem;
    color: #6c757d;
}

.meta-value {
    font-size: 0.8rem;
    font-weight: 500;
}

/* Summary Card */
.summary-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
    position: sticky;
    top: 70px;
}

.summary-header {
    background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
    padding: 1.5rem;
    text-align: center;
    color: white;
}

.summary-logo {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid white;
    margin-bottom: 0.75rem;
}

.summary-logo-placeholder {
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.75rem;
}

.summary-logo-placeholder i {
    font-size: 2rem;
}

.summary-title {
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
    font-family: 'Playfair Display', serif;
}

.summary-body {
    padding: 1.25rem;
}

.summary-section {
    margin-bottom: 1.25rem;
}

.summary-section-title {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #6c757d;
    margin-bottom: 0.75rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e9ecef;
}

.summary-section-title i {
    margin-right: 0.25rem;
}

.summary-info-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.summary-info-item {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
}

.summary-info-item .info-label {
    color: #6c757d;
}

.summary-info-item .info-value {
    color: #2c3e50;
    font-weight: 500;
}

.summary-stats {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin: 1.25rem 0;
}

.stat-circle {
    text-align: center;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 12px;
    flex: 1;
}

.stat-circle .stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
    color: #002868;
}

.stat-circle .stat-label {
    font-size: 0.7rem;
    color: #6c757d;
}

.summary-footer {
    padding: 1rem 1.25rem;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
}

/* Responsive */
@media (max-width: 768px) {
    .report-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }
    
    .permit-meta {
        grid-template-columns: 1fr;
    }
    
    .summary-card {
        position: static;
        margin-bottom: 1rem;
    }
}
</style>

<?php $this->endSection() ?>
