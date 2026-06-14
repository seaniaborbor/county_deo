<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<div class="hero-section" style="padding: 2rem 0;">
    <div class="container">
        <h1><i class="bi bi-file-text"></i> Terms of Use</h1>
        <p>Please read these terms carefully</p>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card">
                <div class="card-body">
                    <h4>1. Acceptance of Terms</h4>
                    <p>By accessing and using the DEO School Management System, you agree to be bound by these Terms of Use.</p>
                    
                    <h4 class="mt-4">2. Use of System</h4>
                    <p>The system is provided for official educational administration purposes only. Unauthorized access or use is prohibited.</p>
                    
                    <h4 class="mt-4">3. Account Responsibility</h4>
                    <p>Users are responsible for maintaining the confidentiality of their login credentials and for all activities under their account.</p>
                    
                    <h4 class="mt-4">4. Data Accuracy</h4>
                    <p>Schools are responsible for ensuring the accuracy of data they submit. The DEO reserves the right to verify and correct information.</p>
                    
                    <h4 class="mt-4">5. Privacy</h4>
                    <p>We collect and process personal data in accordance with our Privacy Policy. Student information is protected and only used for official purposes.</p>
                    
                    <h4 class="mt-4">6. Prohibited Activities</h4>
                    <ul>
                        <li>Unauthorized access to other accounts</li>
                        <li>Uploading false or misleading information</li>
                        <li>Attempting to bypass security measures</li>
                        <li>Using the system for非法 purposes</li>
                    </ul>
                    
                    <h4 class="mt-4">7. Termination</h4>
                    <p>The DEO reserves the right to suspend or terminate access for violations of these terms.</p>
                    
                    <h4 class="mt-4">8. Changes to Terms</h4>
                    <p>We may modify these terms at any time. Continued use constitutes acceptance of modified terms.</p>
                    
                    <h4 class="mt-4">9. Contact</h4>
                    <p>For questions about these terms, contact the District Education Office.</p>
                    
                    <p class="mt-4 text-muted"><small>Last updated: <?= date('d F Y') ?></small></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>