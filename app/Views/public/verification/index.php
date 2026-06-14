<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="hero-badge">
                    <i class="bi bi-shield-check"></i> Official Verification Portal
                </div>
                <h1>Student Verification</h1>
                <p class="lead">Verify the academic status of students in Montserrado County District #2 schools</p>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
    <!-- Verification Form -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="verification-card">
                <div class="card-header-custom">
                    <i class="bi bi-search"></i>
                    <h4>Search Student Records</h4>
                    <span class="header-badge">Instant Results</span>
                </div>
                <div class="card-body-custom">
                    <form action="<?= site_url('verification/search') ?>" method="post" id="verificationForm">
                        <?= csrf_field() ?>
                        
                        <div class="form-floating mb-4">
                            <select class="form-select" id="school_id" name="school_id" required>
                                <option value="">-- Select School --</option>
                                <?php foreach ($schools as $school): ?>
                                    <option value="<?= $school->id ?>" <?= old('school_id') == $school->id ? 'selected' : '' ?>>
                                        <?= esc($school->school_name) ?> (<?= $school->district ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="school_id"><i class="bi bi-building"></i> Select School *</label>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <select class="form-select" id="academic_year_id" name="academic_year_id" required>
                                <option value="">-- Select Academic Year --</option>
                                <?php foreach ($academic_years as $year): ?>
                                    <option value="<?= $year->id ?>" <?= old('academic_year_id') == $year->id ? 'selected' : '' ?>>
                                        <?= $year->year_name ?> <?= $year->is_active ? '(Current)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="academic_year_id"><i class="bi bi-calendar"></i> Select Academic Year *</label>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <input type="text" class="form-control" id="search" name="search" 
                                   placeholder="Enter student name or class" value="<?= old('search') ?>">
                            <label for="search"><i class="bi bi-person"></i> Search by Name or Class (Optional)</label>
                        </div>
                        
                        <div class="form-note mb-4">
                            <i class="bi bi-info-circle"></i> You can leave the search field empty to see all students for the selected school and year.
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-verify">
                            <i class="bi bi-shield-check"></i> Verify Student
                        </button>
                    </form>
                </div>
                <div class="card-footer-custom">
                    <div class="security-note">
                        <i class="bi bi-shield-lock"></i>
                        <span>This is an official government portal. All information is secure and verified.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="row mt-5 g-4">
        <div class="col-md-4">
            <div class="feature-card-verification">
                <div class="feature-icon-verification">
                    <i class="bi bi-person-badge"></i>
                </div>
                <h5>Official Records</h5>
                <p>All information is sourced directly from official DEO records</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card-verification">
                <div class="feature-icon-verification">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h5>Secure & Reliable</h5>
                <p>Your data is protected with enterprise-grade security</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card-verification">
                <div class="feature-icon-verification">
                    <i class="bi bi-clock-history"></i>
                </div>
                <h5>Real-Time Updates</h5>
                <p>Information is updated by schools in real-time</p>
            </div>
        </div>
    </div>
    
    <!-- How It Works Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="howitworks-card">
                <div class="section-badge-center">Simple Process</div>
                <h3 class="text-center mb-4">How Verification Works</h3>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="step-verification">
                            <div class="step-number-verification">1</div>
                            <div class="step-icon-verification">
                                <i class="bi bi-building"></i>
                            </div>
                            <h6>Select School</h6>
                            <p>Choose the school from our registered list</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="step-verification">
                            <div class="step-number-verification">2</div>
                            <div class="step-icon-verification">
                                <i class="bi bi-calendar"></i>
                            </div>
                            <h6>Choose Academic Year</h6>
                            <p>Select the relevant academic year</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="step-verification">
                            <div class="step-number-verification">3</div>
                            <div class="step-icon-verification">
                                <i class="bi bi-search"></i>
                            </div>
                            <h6>View Results</h6>
                            <p>Get instant verification results</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="verification-stats">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="stat-item-verification">
                            <div class="stat-number" id="verifiedSchools">0</div>
                            <div class="stat-label">Schools Registered</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-item-verification">
                            <div class="stat-number" id="verifiedStudents">0</div>
                            <div class="stat-label">Students Verified</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-item-verification">
                            <div class="stat-number" id="verificationRequests">0</div>
                            <div class="stat-label">Verifications Made</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-item-verification">
                            <div class="stat-number" id="activeSchools">0</div>
                            <div class="stat-label">Active Schools</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Need Help Section -->
    <div class="row mt-5 mb-4">
        <div class="col-lg-8 mx-auto text-center">
            <div class="help-card">
                <i class="bi bi-question-circle"></i>
                <h5>Need Assistance?</h5>
                <p>If you're having trouble finding a student record, please contact the District Education Office.</p>
                <a href="<?= site_url('contact') ?>" class="btn btn-outline-primary">
                    <i class="bi bi-envelope"></i> Contact Support
                </a>
            </div>
        </div>
    </div>
</div>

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
    font-size: 3rem;
    color: #002868;
    margin-bottom: 1rem;
}

.hero-section .lead {
    font-size: 1.1rem;
    color: #6c757d;
}

/* Verification Card */
.verification-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #e9ecef;
}

.card-header-custom {
    background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
    padding: 1.25rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.card-header-custom i {
    font-size: 1.25rem;
    color: #BF0A30;
}

.card-header-custom h4 {
    margin: 0;
    color: white;
    font-size: 1.1rem;
    font-family: 'Playfair Display', serif;
}

.header-badge {
    margin-left: auto;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.7rem;
    color: white;
}

.card-body-custom {
    padding: 2rem;
}

.form-floating {
    margin-bottom: 0;
}

.form-floating > .form-control,
.form-floating > .form-select {
    border-radius: 12px;
    border: 1px solid #e9ecef;
    background: white;
}

.form-floating > .form-control:focus,
.form-floating > .form-select:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
}

.form-floating > label {
    color: #6c757d;
    padding-left: 1rem;
}

.form-floating > label i {
    margin-right: 0.5rem;
    color: #BF0A30;
}

.form-note {
    font-size: 0.75rem;
    color: #6c757d;
    padding: 0.5rem 0.5rem 0;
}

.form-note i {
    color: #002868;
    margin-right: 0.25rem;
}

.btn-verify {
    width: 100%;
    padding: 0.875rem;
    font-weight: 600;
    border-radius: 12px;
    font-size: 1rem;
}

.card-footer-custom {
    background: #f8f9fa;
    padding: 1rem 1.5rem;
    border-top: 1px solid #e9ecef;
}

.security-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    color: #6c757d;
}

.security-note i {
    color: #28a745;
}

/* Feature Cards */
.feature-card-verification {
    text-align: center;
    padding: 1.5rem;
    background: white;
    border-radius: 16px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    height: 100%;
}

.feature-card-verification:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

.feature-icon-verification {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.5rem;
    color: #002868;
}

.feature-card-verification h5 {
    margin-bottom: 0.5rem;
    color: #2c3e50;
}

.feature-card-verification p {
    font-size: 0.85rem;
    color: #6c757d;
}

/* How It Works Card */
.howitworks-card {
    background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
    border-radius: 20px;
    padding: 2rem;
    color: white;
}

.section-badge-center {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    padding: 0.25rem 1rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin: 0 auto 1rem;
    width: fit-content;
}

.howitworks-card h3 {
    font-family: 'Playfair Display', serif;
}

.step-verification {
    text-align: center;
    position: relative;
    padding: 1rem;
}

.step-number-verification {
    width: 30px;
    height: 30px;
    background: #BF0A30;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.75rem;
    font-weight: bold;
    font-size: 0.85rem;
}

.step-icon-verification {
    font-size: 2rem;
    margin-bottom: 0.75rem;
    color: #BF0A30;
}

.step-verification h6 {
    margin-bottom: 0.5rem;
}

.step-verification p {
    font-size: 0.8rem;
    opacity: 0.8;
}

/* Statistics Section */
.verification-stats {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    border: 1px solid #e9ecef;
}

.stat-item-verification {
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #002868;
    font-family: 'Playfair Display', serif;
}

.stat-label {
    font-size: 0.8rem;
    color: #6c757d;
}

/* Help Card */
.help-card {
    background: #f8f9fa;
    border-radius: 16px;
    padding: 2rem;
    text-align: center;
}

.help-card i {
    font-size: 2rem;
    color: #BF0A30;
    margin-bottom: 1rem;
}

.help-card h5 {
    margin-bottom: 0.5rem;
    color: #2c3e50;
}

.help-card p {
    color: #6c757d;
    font-size: 0.85rem;
    margin-bottom: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section h1 {
        font-size: 2rem;
    }
    
    .card-body-custom {
        padding: 1.5rem;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .howitworks-card {
        padding: 1.5rem;
    }
}
</style>

<script>
// Load statistics
fetch('<?= site_url('api/stats') ?>')
    .then(response => response.json())
    .then(data => {
        document.getElementById('verifiedSchools').textContent = data.schools || 0;
        document.getElementById('verifiedStudents').textContent = data.students || 0;
        document.getElementById('verificationRequests').textContent = data.verifications || 0;
        document.getElementById('activeSchools').textContent = data.approved_schools || 0;
    })
    .catch(error => console.error('Error loading stats:', error));

// Form submission handler with loading state
document.getElementById('verificationForm')?.addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('.btn-verify');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Verifying...';
});
</script>

<?= $this->endSection() ?>