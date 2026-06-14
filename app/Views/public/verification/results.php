<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="hero-badge">
                    <i class="bi bi-shield-check"></i> Verification Results
                </div>
                <h1>Student Records</h1>
                <p class="lead"><?= esc($selected_school_name) ?> | <?= esc($selected_year_name) ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Search Again Card -->
<section class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="verification-card">
                <div class="card-header-custom">
                    <i class="bi bi-search"></i>
                    <h4>Search Again</h4>
                </div>
                <div class="card-body-custom">
                    <form action="<?= site_url('verification/search') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <select class="form-select" name="school_id" required>
                                    <option value="">-- Select School --</option>
                                    <?php foreach ($schools as $school): ?>
                                        <option value="<?= $school->id ?>" <?= $selected_school == $school->id ? 'selected' : '' ?>>
                                            <?= esc($school->school_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="academic_year_id" required>
                                    <option value="">-- Select Year --</option>
                                    <?php foreach ($academic_years as $year): ?>
                                        <option value="<?= $year->id ?>" <?= $selected_year == $year->id ? 'selected' : '' ?>>
                                            <?= $year->year_name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="search" placeholder="Student name or class..." value="<?= $search ?? '' ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Results Summary -->
<section class="container">
    <div class="row mb-4">
        <div class="col-12">
            <div class="results-summary">
                <i class="bi bi-info-circle"></i> 
                Found <strong><?= $total_count ?></strong> student record(s) for 
                <strong><?= esc($selected_school_name) ?></strong> - <strong><?= esc($selected_year_name) ?></strong>
                <?php if ($search): ?>
                    matching "<strong><?= esc($search) ?></strong>"
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Results Grid -->
<section class="container pb-4">
    <?php if (empty($students)): ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="empty-results">
                    <i class="bi bi-exclamation-triangle"></i>
                    <h4>No Records Found</h4>
                    <p>No student records found for the selected criteria.</p>
                    <a href="<?= site_url('verification') ?>" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Back to Verification
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($students as $student): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="student-card">
                        <div class="student-card-photo">
                            <?php if ($student->thumbnail && file_exists(FCPATH . 'assets/uploads/thumbnails/' . $student->thumbnail)): ?>
                                <img src="<?= base_url('assets/uploads/thumbnails/' . $student->thumbnail) ?>" 
                                     alt="<?= esc($student->student_name) ?>">
                            <?php else: ?>
                                <div class="student-card-no-photo">
                                    <i class="bi bi-person"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="student-card-info">
                            <h5 class="student-card-name"><?= esc($student->student_name) ?></h5>
                            <div class="student-card-detail">
                                <i class="bi bi-bookmark"></i> <?= esc($student->class) ?? 'Not Specified' ?>
                            </div>
                            <div class="student-card-status">
                                <?php 
                                    $statusClass = 'status-secondary';
                                    $statusText = $student->remark ?? 'Not Promoted';
                                    if ($student->remark == 'Failed') {
                                        $statusClass = 'status-danger';
                                    } elseif ($student->remark == 'Expelled') {
                                        $statusClass = 'status-dark';
                                    } elseif ($student->remark == 'Dropped') {
                                        $statusClass = 'status-warning';
                                    }
                                ?>
                                <span class="status-badge <?= $statusClass ?>">
                                    <?= $statusText ?>
                                </span>
                            </div>
                            <div class="student-card-action">
                                <a href="<?= site_url('verification/certificate/' . $student->id) ?>" class="btn btn-outline-primary btn-sm w-100" target="_blank">
                                    <i class="bi bi-download"></i> Download Certificate
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Verification Seal -->
<section class="container">
    <div class="verification-seal">
        <i class="bi bi-shield-check"></i> This is an official verification from the District Education Office - Liberia
    </div>
</section>

<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #FFFFFF 0%, #F8F4E9 100%);
    padding: 3rem 0;
    text-align: center;
    border-bottom: 1px solid #e9ecef;
}

.hero-badge {
    display: inline-block;
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
    padding: 0.25rem 1rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.hero-section h1 {
    font-size: 2.5rem;
    color: #002868;
    margin-bottom: 1rem;
}

.hero-section .lead {
    font-size: 1rem;
    color: #6c757d;
}

/* Verification Card */
.verification-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid #e9ecef;
}

.card-header-custom {
    background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.card-header-custom i {
    font-size: 1.1rem;
    color: #BF0A30;
}

.card-header-custom h4 {
    margin: 0;
    color: white;
    font-size: 1rem;
    font-family: 'Playfair Display', serif;
}

.card-body-custom {
    padding: 1.5rem;
}

/* Results Summary */
.results-summary {
    background: #f8f9fa;
    border-left: 4px solid #002868;
    border-radius: 8px;
    padding: 1rem 1.25rem;
    font-size: 0.9rem;
    color: #495057;
}

.results-summary i {
    color: #002868;
    margin-right: 0.5rem;
}

.results-summary strong {
    color: #002868;
}

/* Student Card */
.student-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.student-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}

.student-card-photo {
    background: #f8f9fa;
    height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.student-card-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.student-card-no-photo {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
}

.student-card-no-photo i {
    font-size: 3rem;
    color: #adb5bd;
}

.student-card-info {
    padding: 1rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.student-card-name {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    font-weight: 700;
    color: #002868;
    margin-bottom: 0.5rem;
}

.student-card-detail {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.student-card-detail i {
    color: #BF0A30;
    width: 20px;
    font-size: 0.75rem;
}

.student-card-status {
    margin-bottom: 1rem;
}

.status-badge {
    display: inline-block;
    padding: 0.2rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-danger {
    background: #BF0A30;
    color: white;
}

.status-dark {
    background: #343a40;
    color: white;
}

.status-warning {
    background: #fd7e14;
    color: white;
}

.status-secondary {
    background: #6c757d;
    color: white;
}

.student-card-action {
    margin-top: auto;
    padding-top: 0.75rem;
}

/* Empty Results */
.empty-results {
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 16px;
    border: 1px solid #e9ecef;
}

.empty-results i {
    font-size: 3rem;
    color: #dee2e6;
    margin-bottom: 1rem;
}

.empty-results h4 {
    margin-bottom: 0.5rem;
    color: #343a40;
}

.empty-results p {
    color: #6c757d;
    margin-bottom: 1rem;
}

/* Verification Seal */
.verification-seal {
    text-align: center;
    margin: 2rem 0 3rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
    font-size: 0.75rem;
    color: #6c757d;
}

.verification-seal i {
    color: #BF0A30;
    margin-right: 0.5rem;
}

/* Form Elements */
.form-select, .form-control {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 0.6rem 0.75rem;
    font-size: 0.9rem;
}

.form-select:focus, .form-control:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
}

.btn-primary {
    background: linear-gradient(135deg, #002868 0%, #BF0A30 100%);
    border: none;
    border-radius: 8px;
    padding: 0.6rem;
    font-weight: 500;
}

.btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 40, 104, 0.2);
}

.btn-outline-primary {
    border: 1px solid #002868;
    color: #002868;
    border-radius: 8px;
    padding: 0.4rem;
    font-size: 0.8rem;
}

.btn-outline-primary:hover {
    background: #002868;
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section h1 {
        font-size: 1.8rem;
    }
    
    .student-card-photo {
        height: 140px;
    }
    
    .card-body-custom {
        padding: 1rem;
    }
}
</style>

<?= $this->endSection() ?>