<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="messages-card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Compose New Message
                    </h4>
                    <span class="header-badge">Broadcast Message</span>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('admin/messages/store') ?>" method="post" id="messageForm">
                        <?= csrf_field() ?>
                        
                        <!-- Recipients Selection -->
                        <div class="mb-4">
                            <label for="recipients" class="form-label">Recipients (School Admins) <span class="text-danger">*</span></label>
                            <div class="recipients-container">
                                <div class="recipients-actions">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllBtn">
                                        <i class="bi bi-check-all"></i> Select All
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllBtn">
                                        <i class="bi bi-x"></i> Deselect All
                                    </button>
                                </div>
                                <select class="form-select recipients-select <?= session('errors.recipients') ? 'is-invalid' : '' ?>" 
                                        id="recipients" name="recipients[]" multiple size="10" required>
                                    <?php foreach ($recipients as $recipient): ?>
                                        <option value="<?= $recipient->id ?>">
                                            <?= esc($recipient->school_name ?? $recipient->username) ?> - <?= esc($recipient->email) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i> Hold Ctrl/Cmd to select multiple recipients
                                </div>
                                <?php if (session('errors.recipients')): ?>
                                    <div class="invalid-feedback d-block"><?= session('errors.recipients') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Subject -->
                        <div class="mb-4">
                            <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                <input type="text" class="form-control <?= session('errors.subject') ? 'is-invalid' : '' ?>" 
                                       id="subject" name="subject" value="<?= old('subject') ?>" required>
                            </div>
                            <?php if (session('errors.subject')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.subject') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Message Content with WYSIWYG -->
                        <div class="mb-4">
                            <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control <?= session('errors.message') ? 'is-invalid' : '' ?>" 
                                      id="message" name="message" required><?= old('message') ?></textarea>
                            <?php if (session('errors.message')): ?>
                                <div class="invalid-feedback d-block"><?= session('errors.message') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Email Notification Option -->
                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" id="send_email" name="send_email">
                            <label class="form-check-label" for="send_email">
                                <i class="bi bi-envelope"></i> Send email notification to recipients
                            </label>
                            <div class="form-text">Recipients will receive an email alert about this message.</div>
                        </div>
                        
                        <!-- Alert -->
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Note:</strong> All messages are logged and tracked. Recipients will see this message in their inbox.
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                            <a href="<?= site_url('admin/messages') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CKEditor 5 for Rich Text Editing -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<style>
/* Header Badge */
.header-badge {
    display: inline-block;
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

/* Messages Card */
.messages-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1rem 1.5rem;
    border-bottom: 2px solid #BF0A30;
}

.card-header h4 {
    font-family: 'Playfair Display', serif;
    color: #002868;
    margin: 0;
}

/* Form Labels */
.form-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

/* Recipients Container */
.recipients-container {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1rem;
}

.recipients-actions {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
}

.recipients-select {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.5rem;
    font-size: 0.85rem;
}

.recipients-select option {
    padding: 0.5rem;
    border-bottom: 1px solid #e9ecef;
}

.recipients-select option:checked {
    background: #002868 linear-gradient(0deg, #002868 0%, #002868 100%);
    color: white;
}

/* Input Group */
.input-group-text {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    color: #6c757d;
}

.form-control {
    border-radius: 0 8px 8px 0;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-control:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
    outline: none;
}

/* Form Text */
.form-text {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

/* Checkbox */
.form-check-input {
    cursor: pointer;
    width: 1rem;
    height: 1rem;
    margin-top: 0.15rem;
}

.form-check-input:checked {
    background-color: #002868;
    border-color: #002868;
}

.form-check-label {
    font-size: 0.85rem;
    color: #2c3e50;
    cursor: pointer;
    margin-left: 0.25rem;
}

.form-check-label i {
    color: #28a745;
}

/* Alert */
.alert-info {
    background: #e3f2fd;
    border-left: 4px solid #002868;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.8rem;
}

.alert-info i {
    color: #002868;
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

.btn-outline-secondary {
    border-radius: 8px;
    padding: 0.5rem 1.25rem;
    font-size: 0.85rem;
    border: 1px solid #e9ecef;
    color: #6c757d;
    background: white;
}

.btn-outline-secondary:hover {
    background: #f8f9fa;
    border-color: #dee2e6;
}

.btn-outline-secondary.btn-sm {
    padding: 0.25rem 0.75rem;
    font-size: 0.7rem;
}

/* CKEditor Customization */
.ck-editor__editable {
    min-height: 350px;
    max-height: 500px;
}

.ck.ck-editor {
    width: 100%;
}

/* Card Body */
.card-body {
    padding: 1.5rem;
}

/* Responsive */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .recipients-actions {
        justify-content: center;
    }
    
    .btn-primary, .btn-outline-secondary {
        flex: 1;
        text-align: center;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
    }
}
</style>

<script>
    let editorInstance = null;
    
    // Initialize CKEditor
    ClassicEditor
        .create(document.querySelector('#message'), {
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough', '|',
                    'bulletedList', 'numberedList', '|',
                    'blockQuote', 'link', '|',
                    'undo', 'redo'
                ]
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' }
                ]
            },
            placeholder: 'Write your message here...',
            removePlugins: ['Title', 'ImageUpload', 'MediaEmbed', 'Table', 'TableToolbar', 'EasyImage'],
        })
        .then(editor => {
            editorInstance = editor;
        })
        .catch(error => {
            console.error('CKEditor error:', error);
        });
    
    // Select All Recipients
    document.getElementById('selectAllBtn')?.addEventListener('click', function() {
        const select = document.getElementById('recipients');
        for (let i = 0; i < select.options.length; i++) {
            select.options[i].selected = true;
        }
    });
    
    // Deselect All Recipients
    document.getElementById('deselectAllBtn')?.addEventListener('click', function() {
        const select = document.getElementById('recipients');
        for (let i = 0; i < select.options.length; i++) {
            select.options[i].selected = false;
        }
    });
    
    // Form submission handler
    document.getElementById('messageForm')?.addEventListener('submit', function(e) {
        if (editorInstance) {
            const content = editorInstance.getData();
            document.querySelector('#message').value = content;
        }
        
        // Validate subject
        const subject = document.getElementById('subject').value.trim();
        if (!subject) {
            e.preventDefault();
            alert('Please enter a subject.');
            return false;
        }
        
        // Validate message content
        const message = editorInstance ? editorInstance.getData().trim() : document.querySelector('#message').value.trim();
        if (!message) {
            e.preventDefault();
            alert('Please enter a message.');
            return false;
        }
        
        // Validate recipients
        const select = document.getElementById('recipients');
        let hasSelected = false;
        for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].selected) {
                hasSelected = true;
                break;
            }
        }
        
        if (!hasSelected) {
            e.preventDefault();
            alert('Please select at least one recipient.');
            return false;
        }
        
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sending...';
    });
</script>

<?= $this->endSection() ?>