<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Edit Article
                    </h4>
                    <span class="header-badge">ID: #<?= $post->id ?></span>
                </div>
                <div class="card-body p-4">
                    <form action="<?= site_url('admin/blog/update/' . $post->id) ?>" method="post" enctype="multipart/form-data" id="blogForm">
                        <?= csrf_field() ?>
                        
                        <div class="mb-4">
                            <label for="title" class="form-label">Article Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= session('errors.title') ? 'is-invalid' : '' ?>" 
                                   id="title" name="title" value="<?= old('title', $post->title) ?>" required>
                            <div class="form-text">Current slug: <code class="slug-code"><?= $post->slug ?></code></div>
                            <?php if (session('errors.title')): ?>
                                <div class="invalid-feedback"><?= session('errors.title') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-4">
                            <label for="excerpt" class="form-label">Excerpt (Short Summary)</label>
                            <textarea class="form-control" id="excerpt" name="excerpt" rows="3"><?= old('excerpt', $post->excerpt) ?></textarea>
                            <div class="form-text">A brief summary shown on blog listing pages.</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="content" class="form-label">Article Content <span class="text-danger">*</span></label>
                            <textarea class="form-control <?= session('errors.content') ? 'is-invalid' : '' ?>" 
                                      id="content" name="content" required><?= old('content', $post->content) ?></textarea>
                            <?php if (session('errors.content')): ?>
                                <div class="invalid-feedback"><?= session('errors.content') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="featured_image" class="form-label">Featured Image</label>
                                <?php if ($post->featured_image && file_exists(FCPATH . 'assets/uploads/blog/' . $post->featured_image)): ?>
                                    <div class="current-image">
                                        <img src="<?= base_url('assets/uploads/blog/' . $post->featured_image) ?>" 
                                             alt="Current featured image" class="current-image-preview">
                                        <div class="current-image-label">Current image</div>
                                    </div>
                                <?php endif; ?>
                                <input type="file" class="form-control" id="featured_image" name="featured_image" accept="image/jpeg,image/png,image/jpg">
                                <div class="form-text">Recommended size: 800x400px. Max size: 2MB. Leave empty to keep current.</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select <?= session('errors.status') ? 'is-invalid' : '' ?>" id="status" name="status" required>
                                    <option value="draft" <?= old('status', $post->status) == 'draft' ? 'selected' : '' ?>>📝 Draft</option>
                                    <option value="published" <?= old('status', $post->status) == 'published' ? 'selected' : '' ?>>✅ Published</option>
                                    <option value="archived" <?= old('status', $post->status) == 'archived' ? 'selected' : '' ?>>📦 Archived</option>
                                </select>
                                <?php if (session('errors.status')): ?>
                                    <div class="invalid-feedback"><?= session('errors.status') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <div class="info-card">
                                    <i class="bi bi-eye"></i>
                                    <div>
                                        <strong>Views</strong>
                                        <span><?= number_format($post->views) ?> total views</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card">
                                    <i class="bi bi-calendar"></i>
                                    <div>
                                        <strong>Created</strong>
                                        <span><?= date('d M Y, h:i A', strtotime($post->created_at)) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($post->published_at): ?>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="info-card">
                                        <i class="bi bi-calendar-check"></i>
                                        <div>
                                            <strong>Published Date</strong>
                                            <span><?= date('d M Y, h:i A', strtotime($post->published_at)) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="alert alert-warning mt-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Note:</strong> Changing the status from Draft to Published will make this article visible to the public.
                        </div>
                        
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Article
                            </button>
                            <a href="<?= site_url('admin/blog') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CKEditor 5 Classic (Free Open Source) -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<style>
/* Form Styles */
.form-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.form-control, .form-select {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-control:focus, .form-select:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
}

.form-text {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

/* Header Badge */
.header-badge {
    display: inline-block;
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

/* Slug Code */
.slug-code {
    background: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-size: 0.75rem;
    color: #dc3545;
}

/* Current Image */
.current-image {
    margin-bottom: 0.75rem;
    text-align: center;
}

.current-image-preview {
    max-height: 100px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.25rem;
}

.current-image-label {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

/* Info Cards */
.info-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.info-card i {
    font-size: 1.25rem;
    color: #002868;
}

.info-card div {
    display: flex;
    flex-direction: column;
}

.info-card strong {
    font-size: 0.7rem;
    color: #6c757d;
    font-weight: 500;
}

.info-card span {
    font-size: 0.85rem;
    font-weight: 600;
    color: #2c3e50;
}

/* Alert */
.alert-warning {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.8rem;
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

/* CKEditor Customization */
.ck-editor__editable {
    min-height: 400px;
    max-height: 600px;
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
    
    .btn-primary, .btn-outline-secondary {
        flex: 1;
        text-align: center;
    }
    
    .d-flex.gap-2 {
        flex-direction: column;
    }
    
    .info-card {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<script>
    let editorInstance = null;
    
    // Initialize CKEditor with existing content
    ClassicEditor
        .create(document.querySelector('#content'), {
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
            placeholder: 'Write your article content here...',
            removePlugins: ['Title', 'ImageUpload', 'MediaEmbed', 'Table', 'TableToolbar', 'EasyImage'],
        })
        .then(editor => {
            editorInstance = editor;
            console.log('CKEditor initialized with existing content');
        })
        .catch(error => {
            console.error('CKEditor error:', error);
        });
    
    // Form submission handler - sync editor content before submit
    document.getElementById('blogForm').addEventListener('submit', function(e) {
        if (editorInstance) {
            const content = editorInstance.getData();
            document.querySelector('#content').value = content;
        }
        
        // Basic validation
        if (!document.querySelector('#title').value.trim()) {
            e.preventDefault();
            alert('Please enter an article title.');
            return false;
        }
        
        if (!editorInstance || !editorInstance.getData().trim()) {
            e.preventDefault();
            alert('Please enter article content.');
            return false;
        }
    });
</script>

<?= $this->endSection() ?>