<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="messages-card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-envelope"></i> Message Details
                    </h4>
                    <div class="action-buttons">
                        <button type="button" class="action-btn delete delete-btn" data-id="<?= $message->id ?>">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                        <a href="<?= site_url('admin/messages') ?>" class="action-btn back">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Message Header -->
                    <div class="message-header-section">
                        <h3 class="message-subject"><?= esc($message->subject) ?></h3>
                        <hr>
                        <div class="message-info-grid">
                            <div class="info-card">
                                <div class="info-icon">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div class="info-details">
                                    <span class="info-label">From</span>
                                    <span class="info-value"><?= esc($message->sender_name) ?></span>
                                </div>
                            </div>
                            <div class="info-card">
                                <div class="info-icon">
                                    <i class="bi bi-calendar"></i>
                                </div>
                                <div class="info-details">
                                    <span class="info-label">Date</span>
                                    <span class="info-value"><?= date('d F Y h:i A', strtotime($message->created_at)) ?></span>
                                </div>
                            </div>
                            <?php if ($message->is_sender): ?>
                                <div class="info-card">
                                    <div class="info-icon">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <div class="info-details">
                                        <span class="info-label">Recipients</span>
                                        <span class="info-value"><?= count($message->recipients) ?> recipient(s)</span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="info-card">
                                    <div class="info-icon">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                    <div class="info-details">
                                        <span class="info-label">Status</span>
                                        <span class="info-value">
                                            <?php if ($message->is_read): ?>
                                                <span class="status-badge read">
                                                    <i class="bi bi-check-circle"></i> Read on <?= date('d M Y h:i A', strtotime($message->read_at)) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="status-badge unread">
                                                    <i class="bi bi-clock"></i> Unread
                                                </span>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Message Content -->
                    <div class="message-content-section">
                        <div class="content-label">
                            <i class="bi bi-chat-text"></i> Message
                        </div>
                        <div class="message-content">
                            <?= nl2br(esc($message->message)) ?>
                        </div>
                    </div>
                    
                    <!-- Recipients List (for sender) -->
                    <?php if ($message->is_sender && isset($message->recipients)): ?>
                        <div class="recipients-section">
                            <div class="section-header">
                                <i class="bi bi-people"></i>
                                <h5>Recipients</h5>
                                <span class="section-badge"><?= count($message->recipients) ?> total</span>
                            </div>
                            <div class="table-responsive">
                                <table class="recipients-table">
                                    <thead>
                                        <tr>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Read At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($message->recipients as $recipient): ?>
                                            <tr>
                                                <td>
                                                    <div class="recipient-info">
                                                        <div class="recipient-avatar">
                                                            <i class="bi bi-person-circle"></i>
                                                        </div>
                                                        <span><?= esc($recipient->username) ?></span>
                                                    </div>
                                                </td>
                                                <td><?= esc($recipient->email) ?></td>
                                                <td>
                                                    <?php if ($recipient->is_read): ?>
                                                        <span class="status-badge read">
                                                            <i class="bi bi-check-circle"></i> Read
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="status-badge unread">
                                                            <i class="bi bi-clock"></i> Unread
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= $recipient->read_at ? date('d M Y h:i A', strtotime($recipient->read_at)) : '—' ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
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

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 1rem;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
}

.action-btn.delete {
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
}

.action-btn.delete:hover {
    background: #BF0A30;
    color: white;
}

.action-btn.back {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.action-btn.back:hover {
    background: #6c757d;
    color: white;
}

/* Message Header Section */
.message-header-section {
    margin-bottom: 1.5rem;
}

.message-subject {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: #002868;
    margin: 0 0 1rem 0;
}

.message-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-top: 1rem;
}

.info-card {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.info-icon {
    width: 40px;
    height: 40px;
    background: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #002868;
    font-size: 1.1rem;
}

.info-details {
    display: flex;
    flex-direction: column;
}

.info-label {
    font-size: 0.65rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 0.85rem;
    font-weight: 600;
    color: #2c3e50;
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

.status-badge.read {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.status-badge.unread {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

/* Message Content Section */
.message-content-section {
    margin-bottom: 1.5rem;
}

.content-label {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.75rem;
    padding: 0.25rem 0.75rem;
    background: #e9ecef;
    border-radius: 20px;
}

.content-label i {
    color: #BF0A30;
}

.message-content {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1.25rem;
    min-height: 200px;
    line-height: 1.6;
    font-size: 0.9rem;
    color: #2c3e50;
    border: 1px solid #e9ecef;
}

/* Recipients Section */
.recipients-section {
    margin-top: 1.5rem;
}

.section-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e9ecef;
}

.section-header i {
    font-size: 1rem;
    color: #BF0A30;
}

.section-header h5 {
    margin: 0;
    font-size: 0.9rem;
    font-weight: 600;
    color: #2c3e50;
}

.section-badge {
    margin-left: auto;
    font-size: 0.7rem;
    color: #6c757d;
}

/* Recipients Table */
.recipients-table {
    width: 100%;
    border-collapse: collapse;
}

.recipients-table th {
    background: #f8f9fa;
    padding: 0.75rem;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.recipients-table td {
    padding: 0.75rem;
    font-size: 0.8rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.recipients-table tr:hover {
    background: #f8f9fa;
}

.recipient-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.recipient-avatar {
    width: 30px;
    height: 30px;
    background: #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 0.9rem;
}

/* Modal */
.modal-header.bg-danger {
    background: linear-gradient(135deg, #BF0A30 0%, #8B0000 100%);
}

.modal-content {
    border-radius: 16px;
    overflow: hidden;
}

/* Responsive */
@media (max-width: 768px) {
    .card-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
    }
    
    .message-info-grid {
        grid-template-columns: 1fr;
    }
    
    .info-card {
        padding: 0.5rem;
    }
    
    .recipients-table {
        min-width: 500px;
    }
}
</style>

<script>
    let deleteId = <?= $message->id ?>;
    let deleteModal = null;
    
    document.addEventListener('DOMContentLoaded', function() {
        deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    });
    
    document.querySelector('.delete-btn')?.addEventListener('click', function() {
        deleteModal.show();
    });
    
    document.getElementById('confirmDelete')?.addEventListener('click', function() {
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
                window.location.href = '<?= site_url('admin/messages') ?>';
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
    });
</script>

<?= $this->endSection() ?>