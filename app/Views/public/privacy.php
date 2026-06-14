<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="hero-section" style="padding: 2rem 0;">
    <div class="container">
        <h1><i class="bi bi-shield-lock"></i> Privacy Policy</h1>
        <p>How we protect your information</p>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card">
                <div class="card-body">
                    <h4>Information We Collect</h4>
                    <p>We collect information necessary for educational administration including:</p>
                    <ul>
                        <li>School registration details</li>
                        <li>Instructor personal and professional information</li>
                        <li>Student academic records</li>
                        <li>User account information</li>
                    </ul>
                    
                    <h4 class="mt-4">How We Use Information</h4>
                    <ul>
                        <li>School registration and approval</li>
                        <li>Public verification of student status</li>
                        <li>Educational reporting and statistics</li>
                        <li>Communication between DEO and schools</li>
                    </ul>
                    
                    <h4 class="mt-4">Data Protection</h4>
                    <p>We implement security measures to protect against unauthorized access, alteration, or destruction of your personal information.</p>
                    
                    <h4 class="mt-4">Information Sharing</h4>
                    <p>We do not sell or share personal information with third parties except:</p>
                    <ul>
                        <li>As required by law</li>
                        <li>For public verification purposes (limited student information)</li>
                        <li>With authorized government agencies</li>
                    </ul>
                    
                    <h4 class="mt-4">Data Retention</h4>
                    <p>We retain records as required by Liberian education regulations. Schools may request data deletion after appropriate retention periods.</p>
                    
                    <h4 class="mt-4">Your Rights</h4>
                    <ul>
                        <li>Access your personal data</li>
                        <li>Request correction of inaccurate data</li>
                        <li>Request data deletion (subject to legal requirements)</li>
                    </ul>
                    
                    <h4 class="mt-4">Contact Us</h4>
                    <p>For privacy concerns, contact the DEO Data Protection Officer.</p>
                    
                    <p class="mt-4 text-muted"><small>Last updated: <?= date('d F Y') ?></small></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>