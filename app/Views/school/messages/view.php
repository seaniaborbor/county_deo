<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-envelope"></i> Message Details
                    </h4>
                    <div>
                        <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="<?= $message->id ?>">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                        <a href="<?= site_url('school/messages') ?>" class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Message Header -->
                    <div class="mb-4">
                        <h3><?= esc($message->subject) ?></h3>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>From:</strong> <?= esc($message->sender_name) ?></p>
                                <p><strong>Date:</strong> <?= date('d F Y h:i A', strtotime($message->created_at)) ?></p>
                            </div>
                            <div class="col-md-6">
                                <?php if ($message->is_sender): ?>
                                    <p><strong>To:</strong> <?= count($message->recipients) ?> recipient(s)</p>
                                <?php else: ?>
                                    <p><strong>Status:</strong> 
                                        <?php if ($message->is_read): ?>
                                            <span class="badge bg-success">Read on <?= date('d M Y h:i A', strtotime($message->read_at)) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Unread</span>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message Content -->
                    <div class="message-content p-3" style="background: #f8f9fa; border-radius: 10px; min-height: 200px;">
                        <?= nl2br(esc($message->message)) ?>
                    </div>
                    
                    <!-- Recipients List (for sender) -->
                    <?php if ($message->is_sender && isset($message->recipients)): ?>
                        <hr>
                        <h5><i class="bi bi-people"></i> Recipients:</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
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
                                            <td><?= esc($recipient->username) ?></td>
                                            <td><?= esc($recipient->email) ?></td>
                                            <td>
                                                <?php if ($recipient->is_read): ?>
                                                    <span class="badge bg-success">Read</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Unread</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $recipient->read_at ? date('d M Y h:i A', strtotime($recipient->read_at)) : 'Not read' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Reply Button (for received messages) -->
                    <?php if (!$message->is_sender): ?>
                        <hr>
                        <div class="text-center">
                            <a href="<?= site_url('school/messages/send') ?>?reply_to=<?= $message->id ?>&subject=RE: <?= urlencode($message->subject) ?>" class="btn btn-primary">
                                <i class="bi bi-reply"></i> Reply
                            </a>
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
            <div class="modal-header" style="background: #dc3545; color: white;">
                <h5 class="modal-title">Confirm Delete</h5>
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

<script>
    let deleteId = <?= $message->id ?>;
    
    document.querySelector('.delete-btn')?.addEventListener('click', function() {
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    });
    
    document.getElementById('confirmDelete')?.addEventListener('click', function() {
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';
        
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
                window.location.href = '<?= site_url('school/messages') ?>';
            } else {
                btn.disabled = false;
                btn.innerHTML = 'Delete';
                alert(data.message);
            }
        })
        .catch(error => {
            btn.disabled = false;
            btn.innerHTML = 'Delete';
            alert('An error occurred while deleting.');
            console.error('Error:', error);
        });
    });
</script>

<?= $this->endSection() ?>