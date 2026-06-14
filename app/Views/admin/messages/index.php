<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <!-- Message Stats Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="messages-sidebar">
                <div class="sidebar-header">
                    <div class="text-center">
                        <a href="<?= site_url('admin/messages/send') ?>" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle"></i> New Message
                        </a>
                    </div>
                </div>
                
                <div class="sidebar-nav">
                    <a href="<?= site_url('admin/messages') ?>" class="nav-item active">
                        <div class="nav-icon">
                            <i class="bi bi-inbox"></i>
                        </div>
                        <div class="nav-text">Inbox</div>
                        <?php if ($stats['unread'] > 0): ?>
                            <span class="nav-badge"><?= $stats['unread'] ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= site_url('admin/messages/sent') ?>" class="nav-item">
                        <div class="nav-icon">
                            <i class="bi bi-send"></i>
                        </div>
                        <div class="nav-text">Sent Messages</div>
                    </a>
                </div>
                
                <div class="sidebar-stats">
                    <div class="stat-item">
                        <i class="bi bi-envelope"></i>
                        <div class="stat-info">
                            <span class="stat-value"><?= $stats['received'] ?></span>
                            <span class="stat-label">Received</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-envelope-open"></i>
                        <div class="stat-info">
                            <span class="stat-value"><?= $stats['received'] - $stats['unread'] ?></span>
                            <span class="stat-label">Read</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="bi bi-envelope-paper"></i>
                        <div class="stat-info">
                            <span class="stat-value"><?= $stats['unread'] ?></span>
                            <span class="stat-label">Unread</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Messages List -->
        <div class="col-md-9">
            <div class="messages-card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-inbox"></i> Inbox
                    </h4>
                    <span class="header-badge"><?= count($messages) ?> messages</span>
                </div>
                
                <div class="card-body p-0">
                    <?php if (empty($messages)): ?>
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <p>No messages in your inbox</p>
                            <a href="<?= site_url('admin/messages/send') ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle"></i> Send First Message
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="messages-list">
                            <?php foreach ($messages as $msg): ?>
                                <div class="message-item <?= $msg->is_read == 0 ? 'unread' : '' ?>">
                                    <div class="message-avatar">
                                        <?php if ($msg->is_read == 0): ?>
                                            <div class="avatar unread-indicator">
                                                <i class="bi bi-envelope-fill"></i>
                                            </div>
                                        <?php else: ?>
                                            <div class="avatar read">
                                                <i class="bi bi-envelope-open"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="message-content">
                                        <a href="<?= site_url('admin/messages/view/' . $msg->message_id) ?>" class="message-link">
                                            <div class="message-header">
                                                <span class="message-subject"><?= esc($msg->subject) ?></span>
                                                <span class="message-date"><?= date('d M Y h:i A', strtotime($msg->created_at)) ?></span>
                                            </div>
                                            <div class="message-meta">
                                                <span class="message-sender">
                                                    <i class="bi bi-person"></i> <?= esc($msg->sender_name) ?>
                                                </span>
                                            </div>
                                            <div class="message-preview">
                                                <?= substr(strip_tags($msg->message), 0, 120) ?>...
                                            </div>
                                        </a>
                                    </div>
                                    <div class="message-actions">
                                        <button type="button" class="action-btn delete-btn" 
                                                data-id="<?= $msg->message_id ?>" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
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
                <h5 class="modal-title">Delete Message</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this message?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<style>
/* Sidebar Styles */
.messages-sidebar {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.sidebar-header {
    background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
    padding: 1.5rem;
}

.sidebar-nav {
    padding: 1rem 0;
}

.sidebar-nav .nav-item {
    display: flex;
    align-items: center;
    padding: 0.75rem 1.5rem;
    text-decoration: none;
    color: #4a5568;
    transition: all 0.2s ease;
    position: relative;
}

.sidebar-nav .nav-item:hover {
    background: #f8f9fa;
}

.sidebar-nav .nav-item.active {
    background: #e8f0fe;
    color: #002868;
    border-right: 3px solid #BF0A30;
}

.sidebar-nav .nav-item .nav-icon {
    width: 32px;
    font-size: 1.2rem;
}

.sidebar-nav .nav-item .nav-text {
    flex: 1;
    font-weight: 500;
}

.sidebar-nav .nav-item .nav-badge {
    background: #BF0A30;
    color: white;
    border-radius: 20px;
    padding: 0.2rem 0.6rem;
    font-size: 0.7rem;
    font-weight: 600;
}

.sidebar-stats {
    padding: 1rem 1.5rem;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 0.75rem;
}

.stat-item:last-child {
    margin-bottom: 0;
}

.stat-item i {
    width: 32px;
    font-size: 1.2rem;
    color: #002868;
}

.stat-info {
    flex: 1;
}

.stat-value {
    display: block;
    font-weight: 700;
    font-size: 1.1rem;
    color: #2c3e50;
}

.stat-label {
    font-size: 0.7rem;
    color: #6c757d;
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
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h4 {
    font-family: 'Playfair Display', serif;
    color: #002868;
    margin: 0;
}

.header-badge {
    background: #e9ecef;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    color: #6c757d;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem;
}

.empty-state i {
    font-size: 3rem;
    color: #dee2e6;
    margin-bottom: 1rem;
}

.empty-state p {
    color: #6c757d;
    margin-bottom: 1rem;
}

/* Messages List */
.messages-list {
    max-height: 600px;
    overflow-y: auto;
}

.message-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e9ecef;
    transition: background 0.2s ease;
    position: relative;
}

.message-item:hover {
    background: #f8f9fa;
}

.message-item.unread {
    background: #f0f7ff;
}

.message-item.unread:hover {
    background: #e8f0fe;
}

.message-avatar {
    flex-shrink: 0;
}

.avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e9ecef;
    color: #6c757d;
    font-size: 1.2rem;
}

.avatar.unread-indicator {
    background: #002868;
    color: white;
}

.avatar.read {
    background: #e9ecef;
    color: #adb5bd;
}

.message-content {
    flex: 1;
    min-width: 0;
}

.message-link {
    text-decoration: none;
    display: block;
}

.message-header {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 0.25rem;
}

.message-subject {
    font-weight: 600;
    color: #2c3e50;
}

.message-item.unread .message-subject {
    color: #002868;
    font-weight: 700;
}

.message-date {
    font-size: 0.7rem;
    color: #adb5bd;
}

.message-meta {
    margin-bottom: 0.5rem;
}

.message-sender {
    font-size: 0.75rem;
    color: #6c757d;
}

.message-sender i {
    font-size: 0.7rem;
    margin-right: 0.25rem;
}

.message-preview {
    font-size: 0.8rem;
    color: #6c757d;
    line-height: 1.4;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.message-actions {
    flex-shrink: 0;
}

.action-btn {
    background: none;
    border: none;
    color: #adb5bd;
    padding: 0.5rem;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.action-btn:hover {
    background: #e9ecef;
    color: #dc3545;
}

/* Scrollbar */
.messages-list::-webkit-scrollbar {
    width: 5px;
}

.messages-list::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.messages-list::-webkit-scrollbar-thumb {
    background: #BF0A30;
    border-radius: 5px;
}

/* Modal */
.modal-header.bg-danger {
    background: linear-gradient(135deg, #BF0A30 0%, #8B0000 100%);
}

/* Responsive */
@media (max-width: 768px) {
    .message-header {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .message-actions {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
    }
    
    .action-btn {
        background: white;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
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
        button.addEventListener('click', function(e) {
            e.preventDefault();
            deleteId = this.dataset.id;
            deleteModal.show();
        });
    });
    
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (deleteId) {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';
            
            fetch('<?= site_url('admin/messages/delete/') ?>' + deleteId, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                    btn.disabled = false;
                    btn.innerHTML = 'Delete';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while deleting.');
                btn.disabled = false;
                btn.innerHTML = 'Delete';
            });
        }
    });
</script>

<?= $this->endSection() ?>