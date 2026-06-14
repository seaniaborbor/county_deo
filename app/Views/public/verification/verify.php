<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <i class="bi bi-person-badge" style="font-size: 3rem; color: var(--liberia-red); margin-bottom: 1rem;"></i>
                <h1>Student Details</h1>
                <p class="lead">Official student record from the District Education Office</p>
            </div>
        </div>
    </div>
</section>

<!-- Student Details Card -->
<section class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="feature-card">
                <div class="feature-card-header" style="border-bottom: 2px solid var(--liberia-red); padding-bottom: 1rem; margin-bottom: 1.5rem;">
                    <h4 style="color: var(--liberia-blue); margin: 0;">
                        <i class="bi bi-file-text" style="color: var(--liberia-red);"></i> Verification Details
                    </h4>
                </div>
                
                <div class="row align-items-center">
                    <!-- Student Photo -->
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        <?php if ($student->thumbnail && file_exists(FCPATH . 'assets/uploads/thumbnails/' . $student->thumbnail)): ?>
                            <img src="<?= base_url('assets/uploads/thumbnails/' . $student->thumbnail) ?>" 
                                 alt="Student Photo" 
                                 class="student-photo-img">
                        <?php else: ?>
                            <div class="student-photo-placeholder">
                                <i class="bi bi-person fs-1"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Student Information -->
                    <div class="col-md-8">
                        <div class="student-info-grid">
                            <div class="info-row">
                                <div class="info-label">Full Name:</div>
                                <div class="info-value"><?= esc($student->student_name) ?></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">School:</div>
                                <div class="info-value"><?= esc($student->school_name) ?></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Class:</div>
                                <div class="info-value"><?= esc($student->class) ?? 'Not Specified' ?></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Status:</div>
                                <div class="info-value">
                                    <?php 
                                        $badgeClass = 'secondary';
                                        $badgeText = $student->remark ?? 'Not Promoted';
                                        if ($student->remark == 'Failed') {
                                            $badgeClass = 'danger';
                                        } elseif ($student->remark == 'Expelled') {
                                            $badgeClass = 'dark';
                                        } elseif ($student->remark == 'Dropped') {
                                            $badgeClass = 'warning';
                                        }
                                    ?>
                                    <span class="status-badge status-<?= $badgeClass ?>">
                                        <?= $badgeText ?>
                                    </span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Academic Year:</div>
                                <div class="info-value"><?= $student->academic_year_id ?></div>
                            </div>
                            <div class="info-row">
                                <div class="info-label">Verification Date:</div>
                                <div class="info-value"><?= date('d F Y') ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <!-- Action Buttons -->
                <div class="text-center">
                    <a href="<?= site_url('verification/certificate/' . $student->id) ?>" class="btn btn-primary" target="_blank">
                        <i class="bi bi-download"></i> Download Certificate
                    </a>
                    <a href="<?= site_url('verification') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-search"></i> New Verification
                    </a>
                </div>
                
                <!-- Verification Seal -->
                <div class="verification-seal mt-4">
                    <i class="bi bi-shield-check"></i> Digitally Verified by District Education Office - Liberia
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .student-photo-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid var(--liberia-red);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .student-photo-placeholder {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: var(--gray-100);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 3px solid var(--liberia-red);
    }
    
    .student-photo-placeholder i {
        font-size: 4rem;
        color: var(--gray-600);
    }
    
    .student-info-grid {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .info-row {
        display: flex;
        border-bottom: 1px solid var(--gray-200);
        padding-bottom: 0.5rem;
    }
    
    .info-label {
        width: 35%;
        font-weight: 600;
        color: var(--gray-800);
    }
    
    .info-value {
        width: 65%;
        color: var(--gray-600);
    }
    
    .status-badge {
        display: inline-block;
        padding: 0.25rem 1rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .status-danger {
        background: var(--liberia-red);
        color: white;
    }
    
    .status-dark {
        background: var(--gray-800);
        color: white;
    }
    
    .status-warning {
        background: #fd7e14;
        color: white;
    }
    
    .status-secondary {
        background: var(--gray-600);
        color: white;
    }
    
    .verification-seal {
        text-align: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--gray-200);
        font-size: 0.8rem;
        color: var(--gray-600);
    }
    
    .verification-seal i {
        color: var(--liberia-red);
        margin-right: 0.5rem;
    }
    
    .btn-outline-secondary {
        border: 1.5px solid var(--gray-200);
        color: var(--gray-600);
        background: transparent;
        margin-left: 0.5rem;
    }
    
    .btn-outline-secondary:hover {
        background: var(--gray-100);
        border-color: var(--gray-300);
    }
    
    @media (max-width: 768px) {
        .info-row {
            flex-direction: column;
        }
        
        .info-label, .info-value {
            width: 100%;
        }
        
        .info-label {
            margin-bottom: 0.25rem;
        }
        
        .student-photo-img, .student-photo-placeholder {
            width: 120px;
            height: 120px;
        }
    }
</style>

<?= $this->endSection() ?>