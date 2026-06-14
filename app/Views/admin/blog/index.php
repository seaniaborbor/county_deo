<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-newspaper"></i> Blog Management
                    </h4>
                    <a href="<?= site_url('admin/blog/create') ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Write New Article
                    </a>
                </div>
                <div class="card-body ">
                    
                    <!-- Status Tabs -->
                    <div class="status-tabs p-3">
                        <a href="<?= site_url('admin/blog') ?>" 
                           class="tab-item <?= empty($current_status) ? 'active' : '' ?>">
                            <i class="bi bi-grid-3x3-gap-fill"></i> All
                            <span class="tab-count"><?= count($posts) ?></span>
                        </a>
                        <a href="<?= site_url('admin/blog?status=published') ?>" 
                           class="tab-item <?= $current_status == 'published' ? 'active' : '' ?>">
                            <i class="bi bi-check-circle"></i> Published
                        </a>
                        <a href="<?= site_url('admin/blog?status=draft') ?>" 
                           class="tab-item <?= $current_status == 'draft' ? 'active' : '' ?>">
                            <i class="bi bi-pencil"></i> Drafts
                        </a>
                        <a href="<?= site_url('admin/blog?status=archived') ?>" 
                           class="tab-item <?= $current_status == 'archived' ? 'active' : '' ?>">
                            <i class="bi bi-archive"></i> Archived
                        </a>
                    </div>
                    
                    <!-- Blog Posts Table -->
                    <div class="table-responsive p-3">
                        <table class="blog-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Views</th>
                                    <th>Published Date</th>
                                    <th style="width: 110px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($posts)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-newspaper fs-1 text-muted"></i>
                                            <p class="mt-2 mb-0">No blog posts found</p>
                                            <a href="<?= site_url('admin/blog/create') ?>" class="btn btn-sm btn-primary mt-2">Write Your First Article</a>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($posts as $post): ?>
                                        <tr class="status-<?= $post->status ?>">
                                            <td class="fw-semibold"><?= $post->id ?></td>
                                            <td class="text-center">
                                                <?php if ($post->featured_image && file_exists(FCPATH . 'assets/uploads/blog/' . $post->featured_image)): ?>
                                                    <img src="<?= base_url('assets/uploads/blog/' . $post->featured_image) ?>" 
                                                         alt="Featured" class="post-thumbnail">
                                                <?php else: ?>
                                                    <div class="post-thumbnail-placeholder">
                                                        <i class="bi bi-image"></i>
                                                    </div>
                                                <?php endif; ?>
                                              </td>
                                            <td>
                                                <strong><?= esc($post->title) ?></strong>
                                                <br><small class="text-muted"><?= substr(esc(strip_tags($post->excerpt ?: $post->content)), 0, 60) ?>...</small>
                                              </td>
                                            <td><code class="slug-code"><?= esc($post->slug) ?></code></td>
                                            <td>
                                                <?php if ($post->status == 'published'): ?>
                                                    <span class="status-badge status-published">
                                                        <i class="bi bi-check-circle"></i> Published
                                                    </span>
                                                <?php elseif ($post->status == 'draft'): ?>
                                                    <span class="status-badge status-draft">
                                                        <i class="bi bi-pencil"></i> Draft
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-badge status-archived">
                                                        <i class="bi bi-archive"></i> Archived
                                                    </span>
                                                <?php endif; ?>
                                              </td>
                                            <td><span class="views-badge"><?= number_format($post->views) ?> views</span></td>
                                            <td>
                                                <?php if ($post->published_at): ?>
                                                    <i class="bi bi-calendar"></i> <?= date('d M Y', strtotime($post->published_at)) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                              </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="<?= site_url('admin/blog/edit/' . $post->id) ?>" class="action-btn edit" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href="<?= site_url('blog/' . $post->slug) ?>" target="_blank" class="action-btn view" title="View">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <button type="button" class="action-btn delete delete-btn" 
                                                            data-id="<?= $post->id ?>" 
                                                            data-name="<?= esc($post->title) ?>" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                              </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deletePostName"></strong>?</p>
                <p class="text-danger">This action cannot be undone. The featured image will also be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<style>
/* Status Tabs */
.status-tabs {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e9ecef;
}

.tab-item {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    color: #6c757d;
    transition: all 0.2s ease;
}

.tab-item:hover {
    background: #f8f9fa;
    color: #2c3e50;
}

.tab-item.active {
    background: #002868;
    color: white;
}

.tab-count {
    background: rgba(255,255,255,0.2);
    padding: 0.1rem 0.4rem;
    border-radius: 20px;
    font-size: 0.65rem;
}

/* Blog Table */
.blog-table {
    width: 100%;
    border-collapse: collapse;
}

.blog-table th {
    background: #f8f9fa;
    padding: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.blog-table td {
    padding: 0.75rem;
    font-size: 0.85rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.blog-table tr:hover {
    background: #f8f9fa;
}

/* Row status styling */
tr.status-draft {
    border-left: 3px solid #ffc107;
}

tr.status-published {
    border-left: 3px solid #28a745;
}

tr.status-archived {
    border-left: 3px solid #6c757d;
}

/* Post Thumbnail */
.post-thumbnail {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
}

.post-thumbnail-placeholder {
    width: 50px;
    height: 50px;
    background: #f8f9fa;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
    font-size: 1.2rem;
}

/* Slug Code */
.slug-code {
    background: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-size: 0.7rem;
    color: #6c757d;
}

/* Status Badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-published {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.status-draft {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.status-archived {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

/* Views Badge */
.views-badge {
    display: inline-block;
    padding: 0.2rem 0.5rem;
    border-radius: 50px;
    font-size: 0.7rem;
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.25rem;
}

.action-btn {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    background: #f8f9fa;
    color: #6c757d;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}

.action-btn:hover {
    transform: translateY(-2px);
}

.action-btn.edit:hover {
    background: #002868;
    color: white;
}

.action-btn.view:hover {
    background: #17a2b8;
    color: white;
}

.action-btn.delete:hover {
    background: #BF0A30;
    color: white;
}

/* Modal */
.modal-header.bg-danger {
    background: linear-gradient(135deg, #BF0A30 0%, #8B0000 100%);
}

/* Empty State */
.text-center.py-5 {
    background: #f8f9fa;
    border-radius: 12px;
}

/* Responsive */
@media (max-width: 768px) {
    .vintage-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .status-tabs {
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: 0.5rem;
    }
    
    .tab-item {
        white-space: nowrap;
    }
    
    .blog-table {
        min-width: 700px;
    }
}
</style>

<script>
    let deleteId = null;
    let deleteModal = null;
    
    document.addEventListener('DOMContentLoaded', function() {
        deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    });
    
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            deleteId = this.dataset.id;
            document.getElementById('deletePostName').textContent = this.dataset.name;
            deleteModal.show();
        });
    });
    
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (deleteId) {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';
            
            fetch('<?= site_url('admin/blog/delete/') ?>' + deleteId, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = 'Delete';
                
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerHTML = 'Delete';
                alert('An error occurred while deleting.');
                console.error('Error:', error);
            });
        }
    });
</script>

<?= $this->endSection() ?>