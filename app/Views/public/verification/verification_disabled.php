<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <i class="bi bi-shield-exclamation" style="font-size: 3rem; color: var(--liberia-red); margin-bottom: 1rem;"></i>
                <h1>Verification Unavailable</h1>
                <p class="lead">The public verification system is currently offline for scheduled maintenance.</p>
            </div>
        </div>
    </div>
</section>

<!-- Maintenance Card -->
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="feature-card text-center">
                <div class="feature-icon">
                    <i class="bi bi-tools"></i>
                    <i class="bi bi-gear"></i>
                </div>
                <h4>System Maintenance</h4>
                <p>The student verification system is currently undergoing scheduled maintenance to improve our services.</p>
                
                <div class="alert alert-info mt-3" style="background: var(--gray-100); border-left-color: var(--liberia-blue);">
                    <i class="bi bi-clock-history me-2"></i>
                    Expected completion: Within 24 hours
                </div>
                
                <p class="mt-3">Please check back later or contact the District Education Office for assistance.</p>
                
                <hr class="my-4">
                
                <div class="contact-info">
                    <p class="mb-2">
                        <i class="bi bi-envelope" style="color: var(--liberia-red);"></i> 
                        <strong>Email:</strong> info@deo.gov.lr
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-telephone" style="color: var(--liberia-red);"></i> 
                        <strong>Phone:</strong> +231-XXX-XXXX
                    </p>
                </div>
                
                <div class="mt-4">
                    <a href="<?= site_url('/') ?>" class="btn btn-outline-primary">
                        <i class="bi bi-house"></i> Return Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Alternative Options -->
<section class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="section-header">
                <h2><i class="bi bi-question-circle"></i> Need Assistance?</h2>
                <p>Our team is ready to help you</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="feature-card text-center" style="padding: 1.5rem;">
                        <div class="feature-icon">
                            <i class="bi bi-envelope-paper"></i>
                        </div>
                        <h5>Email Support</h5>
                        <p class="small">Send us an email and we'll respond within 24 hours.</p>
                        <a href="mailto:info@deo.gov.lr" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-envelope"></i> Send Email
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-card text-center" style="padding: 1.5rem;">
                        <div class="feature-icon">
                            <i class="bi bi-headset"></i>
                        </div>
                        <h5>Visit Our Office</h5>
                        <p class="small">Mon-Fri: 8:00 AM - 5:00 PM</p>
                        <a href="<?= site_url('contact') ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-geo-alt"></i> Get Directions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>