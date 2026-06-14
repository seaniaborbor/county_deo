<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-building"></i> <?= $report_title ?>
                    </h4>
                    <div>
                        <button onclick="window.print()" class="btn btn-secondary btn-sm">
                            <i class="bi bi-printer"></i> Print
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Academic Year Filter -->
                    <form method="get" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Select Academic Year</label>
                            <select name="academic_year_id" class="form-select" onchange="this.form.submit()">
                                <?php foreach ($academic_years as $y): ?>
                                    <option value="<?= $y->id ?>" <?= $selected_year == $y->id ? 'selected' : '' ?>>
                                        <?= $y->year_name ?> <?= $y->is_active ? '(Active)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </form>
                    
                    <!-- School Header -->
                    <div class="text-center mb-4">
                        <?php if ($school->logo && file_exists(FCPATH . 'assets/uploads/schools/' . $school->logo)): ?>
                            <img src="<?= base_url('assets/uploads/schools/' . $school->logo) ?>" 
                                 style="max-height: 80px; margin-bottom: 10px;">
                        <?php endif; ?>
                        <h2><?= esc($school->school_name) ?></h2>
                        <p><?= esc($school->address) ?> | <?= esc($school->district) ?>, <?= esc($school->county) ?></p>
                        <p>Principal: <?= esc($school->principal_name) ?> | Phone: <?= esc($school->phone) ?> | Category: <?= esc($school->category ?? 'Others') ?></p>
                        <hr>
                        <h4>Academic Year: <?= $academic_year ? $academic_year->year_name : 'Not Selected' ?></h4>
                        <p>Generated: <?= $generated_date ?></p>
                    </div>
                    
                    <!-- Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="alert alert-primary text-center">
                                <h3><?= $instructor_count ?></h3>
                                <small>Total Instructors</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-success text-center">
                                <h3><?= $student_count ?></h3>
                                <small>Total Students</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-danger text-center">
                                <h3><?= $student_stats['by_remark']['Failed'] ?? 0 ?></h3>
                                <small>Failed</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="alert alert-warning text-center">
                                <h3><?= ($student_stats['by_remark']['Expelled'] ?? 0) + ($student_stats['by_remark']['Dropped'] ?? 0) ?></h3>
                                <small>Expelled/Dropped</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Instructors Table -->
                    <h5><i class="bi bi-people"></i> Instructors</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Qualification</th>
                                    <th>Teaching Level</th>
                                    <th>Citizen ID</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($instructors)): ?>
                                    <tr><td colspan="5" class="text-center">No instructors found</td></tr>
                                <?php else: ?>
                                    <?php foreach ($instructors as $instructor): ?>
                                        <tr>
                                            <td><?= esc($instructor->full_name) ?></td>
                                            <td><?= $instructor->position ?? 'N/A' ?></td>
                                            <td><?= $instructor->qualification ?? 'N/A' ?></td>
                                            <td><?= $instructor->teaching_level ?? 'N/A' ?></td>
                                            <td><?= esc($instructor->citizen_id_number) ?? 'N/A' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Students Table -->
                    <h5><i class="bi bi-mortarboard"></i> Non-Promoted Students</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Class</th>
                                    <th>Remark</th>
                                    <th>Photo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($students)): ?>
                                    <tr><td colspan="4" class="text-center">No students found</td></tr>
                                <?php else: ?>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td><?= esc($student->student_name) ?></td>
                                            <td><?= esc($student->class) ?? 'N/A' ?></td>
                                            <td><?= $student->remark ?? 'N/A' ?></td>
                                            <td>
                                                <?php if ($student->thumbnail && file_exists(FCPATH . 'assets/uploads/thumbnails/' . $student->thumbnail)): ?>
                                                    <img src="<?= base_url('assets/uploads/thumbnails/' . $student->thumbnail) ?>" 
                                                         style="width: 30px; height: 30px; object-fit: cover; border-radius: 50%;">
                                                <?php else: ?>
                                                    No Photo
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="seal mt-4 text-center">
                        <i class="bi bi-shield-check"></i> Official DEO Report - <?= date('Y') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .btn-group, .vintage-card-header .btn-group, .btn, form {
            display: none !important;
        }
        .vintage-card {
            box-shadow: none !important;
            border: none !important;
        }
    }
</style>

<?= $this->endSection() ?>
