<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <i class="bi bi-envelope" style="font-size: 3rem; color: var(--liberia-red); margin-bottom: 1rem;"></i>
                <h1>Contact Us</h1>
                <p class="lead">Get in touch with the District Education Office<br>Montserrado County District #2 | Left Bank 1B, RL</p>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
    <div class="row">
        <!-- Contact Information Card -->
        <div class="col-lg-5 mb-4">
            <div class="contact-info-card">
                <div class="card-header-custom">
                    <i class="bi bi-info-circle"></i>
                    <h4>Contact Information</h4>
                </div>
                <div class="card-body-custom">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div class="info-content">
                            <strong>Address</strong>
                            <span>District Education Office<br>Montserrado County District #2<br>Left Bank 1B, Republic of Liberia</span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div class="info-content">
                            <strong>Phone Numbers</strong>
                            <span>+231-XXX-XXXX (Main)<br>+231-XXX-XXXX (Support)</span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div class="info-content">
                            <strong>Email Addresses</strong>
                            <span>info@deo.gov.lr (General)<br>support@deo.gov.lr (Support)</span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="info-content">
                            <strong>Office Hours</strong>
                            <span>Monday - Friday: 8:00 AM - 5:00 PM<br>Saturday - Sunday: Closed</span>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer-custom">
                    <div class="emergency-contact">
                        <i class="bi bi-exclamation-triangle"></i>
                        <div>
                            <strong>Emergency / Urgent Matters</strong>
                            <span>+231-XXX-XXXX (24/7 Hotline)</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Map Placeholder -->
            <div class="map-card mt-4">
                <div class="map-placeholder">
                    <i class="bi bi-map"></i>
                    <p>Montserrado County District #2<br>Left Bank 1B, Republic of Liberia</p>
                </div>
            </div>
        </div>
        
        <!-- Contact Form Card -->
        <div class="col-lg-7 mb-4">
            <div class="contact-form-card">
                <div class="card-header-custom">
                    <i class="bi bi-chat-dots"></i>
                    <h4>Send Us a Message</h4>
                    <span class="header-badge">We respond within 24 hours</span>
                </div>
                <div class="card-body-custom">
                    <form action="<?= site_url('contact/submit') ?>" method="post" id="contactForm">
                        <?= csrf_field() ?>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                                    <label for="name"><i class="bi bi-person"></i> Your Name *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Your Email" required>
                                    <label for="email"><i class="bi bi-envelope"></i> Your Email *</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-floating mt-3">
                            <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" required>
                            <label for="subject"><i class="bi bi-tag"></i> Subject *</label>
                        </div>
                        
                        <div class="form-floating mt-3">
                            <textarea class="form-control" id="message" name="message" placeholder="Message" style="height: 150px" required></textarea>
                            <label for="message"><i class="bi bi-chat"></i> Message *</label>
                        </div>
                        
                        <div class="form-note mt-3">
                            <i class="bi bi-info-circle"></i> All fields are required. We'll get back to you within 1-2 business days.
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-submit mt-4">
                            <i class="bi bi-send"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Frequently Asked Questions Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="faq-section">
                <div class="section-header">
                    <h2><i class="bi bi-question-circle"></i> Frequently Asked Questions</h2>
                    <p>Quick answers to common inquiries</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="faq-item">
                            <div class="faq-question">
                                <i class="bi bi-shield-check"></i>
                                <span>How do I verify a student's academic status?</span>
                            </div>
                            <div class="faq-answer">
                                Use our <a href="<?= site_url('verification') ?>">Public Verification Portal</a> by entering the student's name and school details.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="faq-item">
                            <div class="faq-question">
                                <i class="bi bi-building"></i>
                                <span>How does a school register with the DEO?</span>
                            </div>
                            <div class="faq-answer">
                                Schools can register through our portal. After submission, the application will be reviewed and approved by our team.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="faq-item">
                            <div class="faq-question">
                                <i class="bi bi-file-pdf"></i>
                                <span>What documents are needed for registration?</span>
                            </div>
                            <div class="faq-answer">
                                Schools need to submit their registration permit (PDF), school information, principal details, and contact information.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="faq-item">
                            <div class="faq-question">
                                <i class="bi bi-clock-history"></i>
                                <span>How long does verification take?</span>
                            </div>
                            <div class="faq-answer">
                                Student verification is instant through our online portal. School registration review takes 3-5 business days.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Call to Action -->
    <div class="row mt-5 mb-4">
        <div class="col-lg-8 mx-auto text-center">
            <div class="visit-cta">
                <i class="bi bi-building"></i>
                <h4>Visit Our Office</h4>
                <p>District Education Office, Montserrado County District #2<br>Left Bank 1B, Republic of Liberia</p>
                <a href="#" class="btn btn-outline-primary">
                    <i class="bi bi-geo-alt"></i> Get Directions
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Contact Info Card */
.contact-info-card {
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
    font-size: 1.25rem;
    color: var(--liberia-red);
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
    padding: 1.5rem;
}

.info-item {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.info-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.info-icon {
    width: 44px;
    height: 44px;
    background: rgba(0, 40, 104, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #002868;
    flex-shrink: 0;
}

.info-content {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.info-content strong {
    font-size: 0.85rem;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.info-content span {
    font-size: 0.85rem;
    color: #6c757d;
    line-height: 1.5;
}

.card-footer-custom {
    background: #f8f9fa;
    padding: 1rem 1.5rem;
    border-top: 1px solid #e9ecef;
}

.emergency-contact {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.emergency-contact i {
    font-size: 1.5rem;
    color: #BF0A30;
}

.emergency-contact div {
    display: flex;
    flex-direction: column;
}

.emergency-contact strong {
    font-size: 0.8rem;
    color: #2c3e50;
}

.emergency-contact span {
    font-size: 0.8rem;
    color: #BF0A30;
    font-weight: 600;
}

/* Map Card */
.map-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #e9ecef;
}

.map-placeholder {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 2rem;
    text-align: center;
}

.map-placeholder i {
    font-size: 3rem;
    color: #002868;
    margin-bottom: 0.5rem;
    display: block;
}

.map-placeholder p {
    margin: 0;
    color: #6c757d;
    font-size: 0.85rem;
}

/* Contact Form Card */
.contact-form-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid #e9ecef;
}

.form-floating {
    margin-bottom: 0;
}

.form-floating > .form-control,
.form-floating > .form-select {
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.form-floating > .form-control:focus,
.form-floating > .form-select:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
}

.form-floating > label {
    color: #6c757d;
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

.btn-submit {
    width: 100%;
    padding: 0.875rem;
    font-weight: 600;
    border-radius: 10px;
}

/* FAQ Section */
.faq-section {
    background: #f8f9fa;
    border-radius: 16px;
    padding: 2rem;
}

.faq-item {
    background: white;
    border-radius: 12px;
    padding: 1rem;
    transition: all 0.2s ease;
}

.faq-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.faq-question {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #002868;
}

.faq-question i {
    font-size: 1rem;
    color: #BF0A30;
}

.faq-answer {
    font-size: 0.85rem;
    color: #6c757d;
    padding-left: 1.75rem;
}

.faq-answer a {
    color: #002868;
    text-decoration: none;
}

.faq-answer a:hover {
    text-decoration: underline;
}

/* Visit CTA */
.visit-cta {
    background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
    border-radius: 16px;
    padding: 2rem;
    color: white;
    text-align: center;
}

.visit-cta i {
    font-size: 2rem;
    color: var(--liberia-red);
    margin-bottom: 0.5rem;
    display: inline-block;
}

.visit-cta h4 {
    margin-bottom: 0.5rem;
}

.visit-cta p {
    opacity: 0.9;
    margin-bottom: 1rem;
}

.visit-cta .btn-outline-primary {
    border-color: white;
    color: white;
}

.visit-cta .btn-outline-primary:hover {
    background: white;
    color: #002868;
}

/* Section Header */
.section-header {
    text-align: center;
    margin-bottom: 2rem;
}

.section-header h2 {
    font-size: 1.75rem;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.section-header h2 i {
    color: var(--liberia-red);
    margin-right: 0.5rem;
}

.section-header p {
    color: #6c757d;
}

/* Responsive */
@media (max-width: 768px) {
    .card-header-custom {
        flex-wrap: wrap;
    }
    
    .header-badge {
        margin-left: 0;
        width: 100%;
        text-align: center;
        margin-top: 0.5rem;
    }
    
    .info-item {
        flex-direction: column;
        text-align: center;
    }
    
    .info-icon {
        margin: 0 auto;
    }
    
    .emergency-contact {
        flex-direction: column;
        text-align: center;
    }
    
    .faq-question {
        flex-direction: column;
        text-align: center;
    }
    
    .faq-answer {
        text-align: center;
        padding-left: 0;
    }
}
</style>

<script>
// Form submission handler with loading state
document.getElementById('contactForm')?.addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('.btn-submit');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sending...';
});
</script>

<?= $this->endSection() ?>