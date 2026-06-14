<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="hero-badge">
                    <i class="bi bi-shield-check"></i> Official Government Portal
                </div>
                <h1>District Education Office<br><span>Montserrado County #2</span></h1>
                <p class="lead">Reducing academic malpractices through transparency, accountability, and innovation in education.</p>
                <div class="hero-buttons mt-4">
                    <a href="<?= site_url('verification') ?>" class="btn btn-primary btn-lg">
                        <i class="bi bi-shield-check"></i> Verify Student
                    </a>
                    <a href="<?= site_url('about') ?>" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-info-circle"></i> Learn More
                    </a>
                </div>
                <div class="hero-stats mt-5">
                    <div class="stat-item">
                        <span class="stat-number" id="heroSchools">0</span>
                        <span class="stat-label">Schools</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" id="heroInstructors">0</span>
                        <span class="stat-label">Instructors</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" id="heroStudents">0</span>
                        <span class="stat-label">Students</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" id="heroVerifications">0</span>
                        <span class="stat-label">Verifications</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block" data-aos="fade-left">
                <div class="hero-illustration">
                    <div class="illustration-circle">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="illustration-badge">
                        <i class="bi bi-shield-check"></i> Verified
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Purpose Section -->
<section class="purpose-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="section-badge">Our Mission</div>
                <h2 class="section-title">Reducing Academic Malpractices</h2>
                <p class="section-subtitle">We are committed to eliminating academic dishonesty while promoting educational excellence across Montserrado County District #2.</p>
            </div>
        </div>
        <div class="row g-4 mt-3">
            <div class="col-md-3">
                <div class="purpose-card">
                    <div class="purpose-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h4>Prevent Fraud</h4>
                    <p>Eliminate certificate forgery and grade manipulation</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="purpose-card">
                    <div class="purpose-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                    <h4>Ensure Transparency</h4>
                    <p>Open access to student verification records</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="purpose-card">
                    <div class="purpose-icon">
                        <i class="bi bi-database"></i>
                    </div>
                    <h4>Maintain Integrity</h4>
                    <p>Accurate and tamper-proof records</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="purpose-card">
                    <div class="purpose-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h4>Drive Excellence</h4>
                    <p>Promote quality education standards</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Functions Section -->
<section class="functions-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="section-badge light">What We Do</div>
                <h2 class="section-title light">Our Core Functions</h2>
                <p class="section-subtitle light">Serving Montserrado County District #2, Left Bank 1B, Republic of Liberia</p>
            </div>
        </div>
        <div class="row g-4 mt-3">
            <div class="col-md-4">
                <div class="function-card-modern">
                    <div class="function-number">01</div>
                    <div class="function-icon-modern">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4>Oversee Institutions</h4>
                    <p>Supervise and manage all educational institutions within the district</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="function-card-modern">
                    <div class="function-number">02</div>
                    <div class="function-icon-modern">
                        <i class="bi bi-file-check"></i>
                    </div>
                    <h4>Ensure Compliance</h4>
                    <p>Monitor adherence to national education standards</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="function-card-modern">
                    <div class="function-number">03</div>
                    <div class="function-icon-modern">
                        <i class="bi bi-database"></i>
                    </div>
                    <h4>Maintain Records</h4>
                    <p>Keep accurate records of schools, instructors, and students</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="function-card-modern">
                    <div class="function-number">04</div>
                    <div class="function-icon-modern">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Public Verification</h4>
                    <p>Provide transparent verification services</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="function-card-modern">
                    <div class="function-number">05</div>
                    <div class="function-icon-modern">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <h4>Support Schools</h4>
                    <p>Guide schools in delivering quality education</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="function-card-modern">
                    <div class="function-number">06</div>
                    <div class="function-icon-modern">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h4>Data Analytics</h4>
                    <p>Use data to inform educational policy</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section class="news-section">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <div class="section-badge">Stay Informed</div>
                <h2 class="section-title">Latest News & Announcements</h2>
                <p class="section-subtitle">Important updates from the District Education Office</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="<?= site_url('blog') ?>" class="btn btn-outline-primary">
                    View All News <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
        
        <div class="row g-4" id="latestBlogs">
            <div class="col-12 text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="howitworks-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="section-badge light">Simple Process</div>
                <h2 class="section-title light">How Student Verification Works</h2>
                <p class="section-subtitle light">Verify student academic status in three easy steps</p>
            </div>
        </div>
        <div class="row g-4 mt-3">
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4>Select School</h4>
                    <p>Choose the school from our registered list</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-icon">
                        <i class="bi bi-calendar"></i>
                    </div>
                    <h4>Choose Academic Year</h4>
                    <p>Select the relevant academic year</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <div class="step-icon">
                        <i class="bi bi-search"></i>
                    </div>
                    <h4>View Results</h4>
                    <p>Get instant verification results</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="<?= site_url('verification') ?>" class="btn btn-primary btn-lg">
                <i class="bi bi-shield-check"></i> Start Verification Now
            </a>
        </div>
    </div>
</section>

<!-- Impact Section -->
<section class="impact-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="section-badge light">Our Impact</div>
                <h2 class="section-title light">Making a Difference</h2>
                <p class="section-subtitle light">Since our establishment, we've been committed to reducing academic malpractices and improving education quality in Montserrado County District #2.</p>
                <ul class="impact-list-modern mt-4">
                    <li><i class="bi bi-check-circle-fill"></i> Zero tolerance for certificate forgery</li>
                    <li><i class="bi bi-check-circle-fill"></i> Real-time student verification system</li>
                    <li><i class="bi bi-check-circle-fill"></i> Regular school compliance audits</li>
                    <li><i class="bi bi-check-circle-fill"></i> Continuous instructor training programs</li>
                </ul>
                <a href="<?= site_url('about') ?>" class="btn btn-outline-light mt-3">
                    Learn More About Us <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                <div class="impact-stats-grid">
                    <div class="impact-stat-card">
                        <i class="bi bi-building"></i>
                        <div class="impact-stat-number" id="impactSchools">0</div>
                        <div class="impact-stat-label">Registered Schools</div>
                    </div>
                    <div class="impact-stat-card">
                        <i class="bi bi-people"></i>
                        <div class="impact-stat-number" id="impactInstructors">0</div>
                        <div class="impact-stat-label">Qualified Instructors</div>
                    </div>
                    <div class="impact-stat-card">
                        <i class="bi bi-mortarboard"></i>
                        <div class="impact-stat-number" id="impactStudents">0</div>
                        <div class="impact-stat-label">Students Enrolled</div>
                    </div>
                    <div class="impact-stat-card">
                        <i class="bi bi-check-circle"></i>
                        <div class="impact-stat-number" id="impactVerifications">0</div>
                        <div class="impact-stat-label">Verifications Done</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #FFFFFF 0%, #F8F4E9 100%);
    padding: 4rem 0;
    position: relative;
    overflow: hidden;
}

.hero-badge {
    display: inline-block;
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
    padding: 0.25rem 1rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.hero-section h1 {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    color: #2c3e50;
}

.hero-section h1 span {
    color: #002868;
}

.hero-section .lead {
    font-size: 1.2rem;
    color: #6c757d;
    margin-bottom: 1.5rem;
}

.hero-buttons .btn {
    padding: 0.75rem 1.75rem;
    margin-right: 1rem;
}

.hero-stats {
    display: flex;
    gap: 2rem;
    border-top: 1px solid #e9ecef;
    padding-top: 1.5rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 1.5rem;
    font-weight: 700;
    color: #002868;
    font-family: 'Playfair Display', serif;
}

.stat-label {
    font-size: 0.75rem;
    color: #6c757d;
}

/* Hero Illustration */
.hero-illustration {
    position: relative;
    display: inline-block;
}

.illustration-circle {
    width: 280px;
    height: 280px;
    background: linear-gradient(135deg, #002868 0%, #BF0A30 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.illustration-circle i {
    font-size: 6rem;
    color: white;
}

.illustration-badge {
    position: absolute;
    bottom: 20px;
    right: 20px;
    background: white;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #002868;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Section Badges */
.section-badge {
    display: inline-block;
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
    padding: 0.25rem 1rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.section-badge.light {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

.section-title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: #2c3e50;
}

.section-title.light {
    color: white;
}

.section-subtitle {
    font-size: 1.1rem;
    color: #6c757d;
    max-width: 700px;
    margin: 0 auto;
}

.section-subtitle.light {
    color: rgba(255, 255, 255, 0.8);
}

/* Purpose Section */
.purpose-section {
    padding: 4rem 0;
    background: white;
}

.purpose-card {
    text-align: center;
    padding: 1.5rem;
    background: white;
    border-radius: 16px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.purpose-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border-color: #BF0A30;
}

.purpose-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.8rem;
    color: #002868;
}

.purpose-card h4 {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.purpose-card p {
    font-size: 0.85rem;
    color: #6c757d;
}

/* Functions Section */
.functions-section {
    padding: 4rem 0;
    background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
    color: white;
}

.function-card-modern {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 1.5rem;
    position: relative;
    transition: all 0.3s ease;
    height: 100%;
}

.function-card-modern:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.15);
}

.function-number {
    font-size: 2rem;
    font-weight: 700;
    opacity: 0.3;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
}

.function-icon-modern {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: #BF0A30;
}

.function-card-modern h4 {
    font-size: 1.1rem;
    margin-bottom: 0.75rem;
}

.function-card-modern p {
    font-size: 0.85rem;
    opacity: 0.8;
    line-height: 1.5;
}

/* News Section */
.news-section {
    padding: 4rem 0;
    background: white;
}

/* How It Works Section */
.howitworks-section {
    padding: 4rem 0;
    background: #f8f9fa;
}

.step-card {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 16px;
    position: relative;
    transition: all 0.3s ease;
}

.step-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.step-number {
    position: absolute;
    top: -15px;
    left: 20px;
    width: 35px;
    height: 35px;
    background: #BF0A30;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.step-icon {
    font-size: 2.5rem;
    color: #002868;
    margin-bottom: 1rem;
}

.step-card h4 {
    margin-bottom: 0.5rem;
}

.step-card p {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Impact Section */
.impact-section {
    padding: 4rem 0;
    background: linear-gradient(135deg, #002868 0%, #BF0A30 100%);
    color: white;
}

.impact-list-modern {
    list-style: none;
    padding: 0;
}

.impact-list-modern li {
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.impact-list-modern li i {
    color: #28a745;
    font-size: 1.2rem;
}

.impact-stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}

.impact-stat-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 1.5rem;
    text-align: center;
}

.impact-stat-card i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    display: inline-block;
}

.impact-stat-number {
    font-size: 2rem;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
}

.impact-stat-label {
    font-size: 0.75rem;
    opacity: 0.8;
}

/* CTA Section */
.cta-section {
    padding: 4rem 0;
    background: linear-gradient(135deg, #BF0A30 0%, #8B0000 100%);
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section h1 {
        font-size: 2rem;
    }
    
    .section-title {
        font-size: 1.75rem;
    }
    
    .hero-stats {
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .impact-stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .illustration-circle {
        width: 200px;
        height: 200px;
        margin-top: 2rem;
    }
    
    .illustration-circle i {
        font-size: 4rem;
    }
}
</style>

<script>
// Load statistics
fetch('<?= site_url('api/stats') ?>')
    .then(response => response.json())
    .then(data => {
        document.getElementById('heroSchools').textContent = data.schools || 0;
        document.getElementById('heroInstructors').textContent = data.instructors || 0;
        document.getElementById('heroStudents').textContent = data.students || 0;
        document.getElementById('heroVerifications').textContent = data.verifications || 0;
        
        document.getElementById('impactSchools').textContent = data.schools || 0;
        document.getElementById('impactInstructors').textContent = data.instructors || 0;
        document.getElementById('impactStudents').textContent = data.students || 0;
        document.getElementById('impactVerifications').textContent = data.verifications || 0;
    })
    .catch(error => console.error('Error loading stats:', error));

// Load latest blog posts
fetch('<?= site_url('api/blog/latest') ?>')
    .then(response => response.json())
    .then(data => {
        const container = document.getElementById('latestBlogs');
        if (data.length === 0) {
            container.innerHTML = '<div class="col-12 text-center"><p class="text-muted">No news articles yet. Check back soon!</p></div>';
            return;
        }
        
        let html = '';
        data.forEach(blog => {
            html += `
                <div class="col-md-4">
                    <div class="blog-card">
                        <div class="blog-image">
                            <img src="${blog.image_url || 'https://placehold.co/400x200/f8f9fa/002868?text=News'}" alt="${blog.title}">
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <i class="bi bi-calendar"></i> ${new Date(blog.created_at).toLocaleDateString()}
                            </div>
                            <h5 class="blog-title"><a href="<?= site_url('blog/') ?>/${blog.slug || blog.id}">${escapeHtml(blog.title)}</a></h5>
                            <p class="blog-excerpt">${escapeHtml(blog.excerpt || blog.content.substring(0, 100))}...</p>
                            <a href="<?= site_url('blog/') ?>/${blog.slug || blog.id}" class="btn btn-sm btn-outline-primary">Read More →</a>
                        </div>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
    })
    .catch(error => {
        console.error('Error loading blogs:', error);
        document.getElementById('latestBlogs').innerHTML = '<div class="col-12 text-center"><p class="text-muted">Unable to load news. Please try again later.</p></div>';
    });

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<?= $this->endSection() ?>