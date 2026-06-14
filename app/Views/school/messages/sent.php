<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-3 mb-4">
            <!-- Message Stats Sidebar -->
            <div class="vintage-card">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <a href="<?= site_url('school/messages/send') ?>" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle"></i> New Message
                        </a>
                    </div>
                    <hr>
                    <ul class="nav nav-pills flex-column">
                        <li class="nav-item mb-2">
                            <a href="<?= site_url('school/messages') ?>" class="nav-link text-dark">
                                <i class="bi bi-inbox"></i> Inbox
                                <?php if ($stats['unread'] > 0): ?>
                                    <span class="badge bg-danger float-end"><?= $stats['unread'] ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="<?= site_url('school/messages/sent') ?>" class="nav-link active bg-primary">
                                <i class="bi bi-send"></i> Sent
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <div class="small text-muted">
                        <p class="mb-1"><i class="bi bi-envelope"></i> Sent: <?= $stats['sent'] ?></p>
                        <p class="mb-0"><i class="bi bi-archive"></i> Archived: <?= $stats['archived'] ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="vintage-card">
                <div class="vintage-card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-send"></i> Sent Messages
                    </h4>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($messages)): ?>
                        <div class="text-center p-5">
                            <i class="bi bi-send fs-1 text-muted"></i>
                            <p class="text-muted mt-2">No sent messages.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($messages as $msg): ?>
                                <div class="list-group-item list-group-item-action">
                                    <div class="row align-items-center">
                                        <div class="col-md-1 text-center">
                                            <i class="bi bi-send-fill text-success fs-5"></i>
                                        </div>
                                        <div class="col-md-8">
                                            <a href="<?= site_url('school/messages/view/' . $msg->id) ?>" class="text-decoration-none">
                                                <strong><?= esc($msg->subject) ?></strong>
                                                <div class="small text-muted">
                                                    To: <?= $msg->recipient_count ?> recipient(s) | 
                                                    <?= date('d M Y h:i A', strtotime($msg->created_at)) ?>
                                                </div>
                                                <div class="small">
                                                    <?= substr(strip_tags($msg->message), 0, 100) ?>...
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3 text-end">
                                            <button type="button" class="btn btn-sm btn-warning archive-btn" 
                                                    data-id="<?= $msg->id ?>" title="Archive">
                                                <i class="bi bi-archive"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger delete-btn" 
                                                    data-id="<?= $msg->id ?>" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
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

<script>
    // Archive functionality
    document.querySelectorAll('.archive-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('Archive this message?')) {
                fetch('<?= site_url('school/messages/archive/') ?>' + id, {
                    method: 'POST',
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
                    }
                });
            }
        });
    });
    
    // Delete functionality (same as inbox)
    let deleteId = null;
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            deleteId = this.dataset.id;
            deleteModal.show();
        });
    });
    
    document.getElementById('confirmDelete')?.addEventListener('click', function() {
        if (deleteId) {
            fetch('<?= site_url('school/messages/delete/') ?>' + deleteId, {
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
                }
            });
        }
    });
</script>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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

<?= $this->endSection() ?>