<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-gear-fill me-2"></i> System Settings
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Settings Tabs -->
                    <ul class="settings-tabs" id="settingsTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="tab-btn active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
                                <i class="bi bi-building"></i> General
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="tab-btn" id="email-tab" data-bs-toggle="tab" data-bs-target="#email" type="button" role="tab">
                                <i class="bi bi-envelope"></i> Email
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="tab-btn" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload" type="button" role="tab">
                                <i class="bi bi-cloud-upload"></i> Upload
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="tab-btn" id="features-tab" data-bs-toggle="tab" data-bs-target="#features" type="button" role="tab">
                                <i class="bi bi-toggle-on"></i> Features
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content mt-4" id="settingsTabContent">
                        <!-- General Settings Tab -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <div class="settings-form">
                                <form action="<?= site_url('admin/settings/update-general') ?>" method="post">
                                    <?= csrf_field() ?>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="system_name" class="form-label">System Name <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                                <input type="text" class="form-control" id="system_name" name="system_name" 
                                                       value="<?= old('system_name', $settings['system_name'] ?? SYSTEM_NAME) ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="system_short_name" class="form-label">Short Name <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                                <input type="text" class="form-control" id="system_short_name" name="system_short_name" 
                                                       value="<?= old('system_short_name', $settings['system_short_name'] ?? 'DEO') ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="district_name" class="form-label">District Name <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                                <input type="text" class="form-control" id="district_name" name="district_name" 
                                                       value="<?= old('district_name', $settings['district_name'] ?? '') ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="district_phone" class="form-label">District Phone</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                                <input type="text" class="form-control" id="district_phone" name="district_phone" 
                                                       value="<?= old('district_phone', $settings['district_phone'] ?? '') ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="district_email" class="form-label">District Email</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                                <input type="email" class="form-control" id="district_email" name="district_email" 
                                                       value="<?= old('district_email', $settings['district_email'] ?? '') ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <label for="district_office_address" class="form-label">Office Address</label>
                                            <textarea class="form-control" id="district_office_address" name="district_office_address" rows="3"><?= old('district_office_address', $settings['district_office_address'] ?? '') ?></textarea>
                                        </div>
                                        
                                        <div class="col-12">
                                            <label for="footer_copyright" class="form-label">Footer Copyright</label>
                                            <input type="text" class="form-control" id="footer_copyright" name="footer_copyright" 
                                                   value="<?= old('footer_copyright', $settings['footer_copyright'] ?? '') ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="form-actions mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Save General Settings
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Email Settings Tab -->
                        <div class="tab-pane fade" id="email" role="tabpanel">
                            <div class="settings-form">
                                <form action="<?= site_url('admin/settings/update-email') ?>" method="post">
                                    <?= csrf_field() ?>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="mail_protocol" class="form-label">Mail Protocol</label>
                                            <select class="form-select" id="mail_protocol" name="mail_protocol">
                                                <option value="smtp" <?= ($settings['mail_protocol'] ?? 'smtp') == 'smtp' ? 'selected' : '' ?>>SMTP</option>
                                                <option value="mail" <?= ($settings['mail_protocol'] ?? '') == 'mail' ? 'selected' : '' ?>>PHP Mail</option>
                                                <option value="sendmail" <?= ($settings['mail_protocol'] ?? '') == 'sendmail' ? 'selected' : '' ?>>Sendmail</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="mail_host" class="form-label">SMTP Host <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-server"></i></span>
                                                <input type="text" class="form-control" id="mail_host" name="mail_host" 
                                                       value="<?= old('mail_host', $settings['mail_host'] ?? 'smtp.gmail.com') ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="mail_port" class="form-label">SMTP Port <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-plug"></i></span>
                                                <input type="number" class="form-control" id="mail_port" name="mail_port" 
                                                       value="<?= old('mail_port', $settings['mail_port'] ?? '587') ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="mail_encryption" class="form-label">Encryption</label>
                                            <select class="form-select" id="mail_encryption" name="mail_encryption">
                                                <option value="tls" <?= ($settings['mail_encryption'] ?? 'tls') == 'tls' ? 'selected' : '' ?>>TLS</option>
                                                <option value="ssl" <?= ($settings['mail_encryption'] ?? '') == 'ssl' ? 'selected' : '' ?>>SSL</option>
                                                <option value="" <?= ($settings['mail_encryption'] ?? '') == '' ? 'selected' : '' ?>>None</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="mail_username" class="form-label">SMTP Username</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                                <input type="text" class="form-control" id="mail_username" name="mail_username" 
                                                       value="<?= old('mail_username', $settings['mail_username'] ?? '') ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="mail_password" class="form-label">SMTP Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                                <input type="password" class="form-control" id="mail_password" name="mail_password" 
                                                       value="<?= old('mail_password', $settings['mail_password'] ?? '') ?>">
                                            </div>
                                            <div class="form-text">Leave blank to keep current password</div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="mail_from_email" class="form-label">From Email <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                                <input type="email" class="form-control" id="mail_from_email" name="mail_from_email" 
                                                       value="<?= old('mail_from_email', $settings['mail_from_email'] ?? 'noreply@deo.gov.lr') ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="mail_from_name" class="form-label">From Name <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                                <input type="text" class="form-control" id="mail_from_name" name="mail_from_name" 
                                                       value="<?= old('mail_from_name', $settings['mail_from_name'] ?? 'DEO System') ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-info mt-4">
                                        <i class="bi bi-info-circle me-2"></i>
                                        <strong>Note:</strong> SMTP settings are required for email notifications. Contact your IT administrator for correct values.
                                    </div>
                                    
                                    <div class="form-actions mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Save Email Settings
                                        </button>
                                        <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#testEmailModal">
                                            <i class="bi bi-envelope-paper"></i> Test Email
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Upload Settings Tab -->
                        <div class="tab-pane fade" id="upload" role="tabpanel">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="settings-form">
                                        <form action="<?= site_url('admin/settings/update-upload') ?>" method="post">
                                            <?= csrf_field() ?>
                                            
                                            <div class="mb-3">
                                                <label for="max_logo_size" class="form-label">Max Logo Size (bytes)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bi bi-image"></i></span>
                                                    <input type="number" class="form-control" id="max_logo_size" name="max_logo_size" 
                                                           value="<?= old('max_logo_size', $settings['max_logo_size'] ?? '2097152') ?>" required>
                                                </div>
                                                <div class="form-text">2MB = 2097152 bytes</div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="max_photo_size" class="form-label">Max Photo Size (bytes)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bi bi-camera"></i></span>
                                                    <input type="number" class="form-control" id="max_photo_size" name="max_photo_size" 
                                                           value="<?= old('max_photo_size', $settings['max_photo_size'] ?? '5242880') ?>" required>
                                                </div>
                                                <div class="form-text">5MB = 5242880 bytes</div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label for="allowed_image_types" class="form-label">Allowed Image Types</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bi bi-filetype-jpg"></i></span>
                                                    <input type="text" class="form-control" id="allowed_image_types" name="allowed_image_types" 
                                                           value="<?= old('allowed_image_types', $settings['allowed_image_types'] ?? 'jpg,jpeg,png') ?>" required>
                                                </div>
                                                <div class="form-text">Comma separated: jpg, jpeg, png, gif</div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="thumbnail_width" class="form-label">Thumbnail Width (px)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="bi bi-arrows-expand"></i></span>
                                                        <input type="number" class="form-control" id="thumbnail_width" name="thumbnail_width" 
                                                               value="<?= old('thumbnail_width', $settings['thumbnail_width'] ?? '150') ?>" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6 mb-3">
                                                    <label for="thumbnail_height" class="form-label">Thumbnail Height (px)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i class="bi bi-arrows-expand"></i></span>
                                                        <input type="number" class="form-control" id="thumbnail_height" name="thumbnail_height" 
                                                               value="<?= old('thumbnail_height', $settings['thumbnail_height'] ?? '150') ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="form-actions mt-3">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-save"></i> Save Upload Settings
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="logo-card">
                                        <div class="logo-card-header">
                                            <i class="bi bi-image"></i>
                                            <h5>System Logo</h5>
                                        </div>
                                        <div class="logo-card-body text-center">
                                            <?php if (!empty($settings['system_logo']) && file_exists(FCPATH . 'assets/uploads/' . $settings['system_logo'])): ?>
                                                <div class="current-logo">
                                                    <img src="<?= base_url('assets/uploads/' . $settings['system_logo']) ?>" 
                                                         alt="System Logo" class="system-logo">
                                                    <p class="text-muted small mt-2">Current logo</p>
                                                </div>
                                            <?php else: ?>
                                                <div class="no-logo">
                                                    <i class="bi bi-image"></i>
                                                    <p>No logo uploaded</p>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <form action="<?= site_url('admin/settings/upload-logo') ?>" method="post" enctype="multipart/form-data" id="logoForm">
                                                <?= csrf_field() ?>
                                                <div class="mb-3">
                                                    <input type="file" class="form-control" name="system_logo" accept="image/jpeg,image/png,image/jpg" id="logoInput">
                                                    <div class="form-text">Max size: 2MB. Allowed: JPG, JPEG, PNG</div>
                                                </div>
                                                <button type="submit" class="btn btn-success" id="uploadLogoBtn">
                                                    <i class="bi bi-cloud-upload"></i> Upload Logo
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Features Tab -->
                        <div class="tab-pane fade" id="features" role="tabpanel">
                            <div class="settings-form">
                                <form action="<?= site_url('admin/settings/update-features') ?>" method="post">
                                    <?= csrf_field() ?>
                                    
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="feature-switch-card">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" 
                                                           value="1" <?= ($settings['maintenance_mode'] ?? false) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="maintenance_mode">
                                                        <strong><i class="bi bi-hdd-stack"></i> Maintenance Mode</strong>
                                                        <span class="d-block text-muted small">When enabled, only admins can access the system</span>
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="feature-switch-card">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="public_verification_enabled" name="public_verification_enabled" 
                                                           value="1" <?= ($settings['public_verification_enabled'] ?? true) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="public_verification_enabled">
                                                        <strong><i class="bi bi-shield-check"></i> Public Verification</strong>
                                                        <span class="d-block text-muted small">Allow public to verify student status</span>
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="feature-switch-card">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="school_registration_enabled" name="school_registration_enabled" 
                                                           value="1" <?= ($settings['school_registration_enabled'] ?? true) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="school_registration_enabled">
                                                        <strong><i class="bi bi-building-add"></i> School Registration</strong>
                                                        <span class="d-block text-muted small">Allow new school registrations</span>
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="feature-switch-card">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="csv_import_enabled" name="csv_import_enabled" 
                                                           value="1" <?= ($settings['csv_import_enabled'] ?? true) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="csv_import_enabled">
                                                        <strong><i class="bi bi-file-spreadsheet"></i> CSV Import</strong>
                                                        <span class="d-block text-muted small">Allow CSV import for instructors and students</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="setting-input-card">
                                                <label for="login_attempts" class="form-label">Max Login Attempts</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                                    <input type="number" class="form-control" id="login_attempts" name="login_attempts" 
                                                           value="<?= old('login_attempts', $settings['login_attempts'] ?? '5') ?>" required>
                                                </div>
                                                <div class="form-text">Number of failed attempts before account lockout</div>
                                            </div>
                                            
                                            <div class="setting-input-card">
                                                <label for="session_timeout" class="form-label">Session Timeout (seconds)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                                    <input type="number" class="form-control" id="session_timeout" name="session_timeout" 
                                                           value="<?= old('session_timeout', $settings['session_timeout'] ?? '3600') ?>" required>
                                                </div>
                                                <div class="form-text">3600 seconds = 1 hour</div>
                                            </div>
                                            
                                            <div class="setting-input-card">
                                                <label for="per_page" class="form-label">Items Per Page</label>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="bi bi-table"></i></span>
                                                    <input type="number" class="form-control" id="per_page" name="per_page" 
                                                           value="<?= old('per_page', $settings['per_page'] ?? '15') ?>" required>
                                                </div>
                                                <div class="form-text">Number of records shown per page in tables</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-actions mt-4">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Save Feature Settings
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Test Email Modal -->
<div class="modal fade" id="testEmailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= site_url('admin/settings/test-email') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Test Email Configuration</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="test_email" class="form-label">Send test email to:</label>
                        <input type="email" class="form-control" id="test_email" name="test_email" placeholder="recipient@example.com" required>
                        <div class="form-text">A test email will be sent to this address using your SMTP settings</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Test Email</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Settings Tabs */
.settings-tabs {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 0.5rem;
    margin-bottom: 0;
    list-style: none;
}

.tab-btn {
    background: transparent;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 500;
    color: #6c757d;
    transition: all 0.2s ease;
    cursor: pointer;
}

.tab-btn i {
    margin-right: 0.5rem;
}

.tab-btn:hover {
    background: #f8f9fa;
    color: #2c3e50;
}

.tab-btn.active {
    background: #002868;
    color: white;
}

/* Form Styles */
.settings-form {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1.5rem;
}

.form-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.input-group-text {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    color: #6c757d;
}

.form-control, .form-select {
    border-radius: 0 8px 8px 0;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-control:focus, .form-select:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
    outline: none;
}

textarea.form-control {
    border-radius: 8px;
}

.form-text {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-start;
    border-top: 1px solid #e9ecef;
    padding-top: 1.5rem;
    margin-top: 1.5rem;
}

/* Alert */
.alert-info {
    background: #e3f2fd;
    border-left: 4px solid #002868;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.8rem;
}

/* Logo Card */
.logo-card {
    background: #f8f9fa;
    border-radius: 12px;
    overflow: hidden;
}

.logo-card-header {
    background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
    padding: 0.75rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.logo-card-header i {
    color: #002868;
}

.logo-card-header h5 {
    margin: 0;
    font-size: 0.9rem;
    font-weight: 600;
}

.logo-card-body {
    padding: 1.5rem;
}

.current-logo {
    margin-bottom: 1rem;
}

.system-logo {
    max-height: 100px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.25rem;
}

.no-logo {
    padding: 1rem;
    margin-bottom: 1rem;
}

.no-logo i {
    font-size: 2rem;
    color: #adb5bd;
    margin-bottom: 0.5rem;
}

.no-logo p {
    margin: 0;
    color: #6c757d;
}

/* Feature Switch Cards */
.feature-switch-card {
    background: white;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
    border: 1px solid #e9ecef;
}

.feature-switch-card .form-switch {
    padding-left: 3rem;
}

.feature-switch-card .form-check-input {
    width: 2.5rem;
    height: 1.3rem;
    margin-left: -3rem;
}

.feature-switch-card .form-check-input:checked {
    background-color: #002868;
    border-color: #002868;
}

/* Setting Input Cards */
.setting-input-card {
    background: white;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
    border: 1px solid #e9ecef;
}

/* Buttons */
.btn-primary {
    background: #002868;
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    background: #001a4d;
    transform: translateY(-1px);
}

.btn-outline-info {
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-size: 0.85rem;
}

.btn-success {
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-size: 0.85rem;
}

/* Modal */
.modal-header.bg-info {
    background: linear-gradient(135deg, #17a2b8 0%, #117a8b 100%);
}

/* Responsive */
@media (max-width: 768px) {
    .settings-tabs {
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: 0.5rem;
    }
    
    .tab-btn {
        white-space: nowrap;
    }
    
    .settings-form {
        padding: 1rem;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .form-actions .btn {
        width: 100%;
    }
}
</style>

<script>
// Logo upload form handler
document.getElementById('logoForm')?.addEventListener('submit', function(e) {
    const fileInput = document.getElementById('logoInput');
    const uploadBtn = document.getElementById('uploadLogoBtn');
    
    if (!fileInput.files.length) {
        e.preventDefault();
        alert('Please select a file to upload.');
        return;
    }
    
    const file = fileInput.files[0];
    const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    
    if (!validTypes.includes(file.type)) {
        e.preventDefault();
        alert('Invalid file type. Please upload JPG, JPEG, or PNG images only.');
        return;
    }
    
    if (file.size > 2 * 1024 * 1024) {
        e.preventDefault();
        alert('File size exceeds 2MB limit.');
        return;
    }
    
    uploadBtn.disabled = true;
    uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Uploading...';
});
</script>

<?= $this->endSection() ?>