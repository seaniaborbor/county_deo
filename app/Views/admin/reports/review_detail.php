<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-file-text"></i> Review Submission
                    </h4>
                    <a href="<?= site_url('admin/reports/review?type=' . $type) ?>" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    
                    <!-- School Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-box">
                                <label>School Name</label>
                                <p><strong><?= esc($item->school_name) ?></strong></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <label>Principal</label>
                                <p><?= esc($item->principal_name ?? 'N/A') ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($type == 'permit'): ?>
                        <!-- Permit Details -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="info-box">
                                    <label>Registration Permit File</label>
                                    <p>
                                        <a href="<?= base_url('assets/uploads/permits/' . $item->permit_file) ?>" 
                                           class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="bi bi-file-pdf"></i> View Permit PDF
                                        </a>
                                        <br>
                                        <small class="text-muted">Original: <?= esc($item->permit_original_name) ?></small>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="info-box">
                                    <label>Description / Notes</label>
                                    <div class="content-box">
                                        <?= nl2br(esc($item->description)) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    <?php else: ?>
                        <!-- Statistics Details -->
                        <h5 class="mb-3">Student Enrollment</h5>
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="stat-card-sm">
                                    <span class="stat-label-sm">Male Students</span>
                                    <span class="stat-value"><?= number_format($item->total_male_students) ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card-sm">
                                    <span class="stat-label-sm">Female Students</span>
                                    <span class="stat-value"><?= number_format($item->total_female_students) ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card-sm">
                                    <span class="stat-label-sm">Total Students</span>
                                    <span class="stat-value"><?= number_format($item->total_students) ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card-sm">
                                    <span class="stat-label-sm">Submission Date</span>
                                    <span class="stat-value"><?= date('d M Y', strtotime($item->submission_date)) ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <h5 class="mb-3">Dropout Statistics</h5>
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="stat-card-sm warning">
                                    <span class="stat-label-sm">Male Dropouts</span>
                                    <span class="stat-value"><?= number_format($item->dropout_male) ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card-sm warning">
                                    <span class="stat-label-sm">Female Dropouts</span>
                                    <span class="stat-value"><?= number_format($item->dropout_female) ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card-sm warning">
                                    <span class="stat-label-sm">Total Dropouts</span>
                                    <span class="stat-value"><?= number_format($item->total_dropout) ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card-sm warning">
                                    <span class="stat-label-sm">Dropout Rate</span>
                                    <span class="stat-value">
                                        <?php 
                                            $rate = $item->total_students > 0 ? round(($item->total_dropout / $item->total_students) * 100, 1) : 0;
                                            echo $rate . '%';
                                        ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <h5 class="mb-3">Academic Results</h5>
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="stat-card-sm success">
                                    <span class="stat-label-sm">Promoted</span>
                                    <span class="stat-value"><?= number_format($item->total_promoted) ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card-sm danger">
                                    <span class="stat-label-sm">Failed</span>
                                    <span class="stat-value"><?= number_format($item->total_failed) ?></span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card-sm">
                                    <span class="stat-label-sm">Pass Rate</span>
                                    <span class="stat-value">
                                        <?php 
                                            $passed = $item->total_promoted + $item->total_failed;
                                            $rate = $passed > 0 ? round(($item->total_promoted / $passed) * 100, 1) : 0;
                                            echo $rate . '%';
                                        ?>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card-sm">
                                    <span class="stat-label-sm">Completion Rate</span>
                                    <span class="stat-value">
                                        <?php 
                                            $rate = $item->total_students > 0 ? round((($item->total_students - $item->total_dropout) / $item->total_students) * 100, 1) : 0;
                                            echo $rate . '%';
                                        ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($item->additional_notes): ?>
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="info-box">
                                        <label>Additional Notes</label>
                                        <div class="content-box">
                                            <?= nl2br(esc($item->additional_notes)) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <!-- Review Comments (if any) -->
                    <?php if ($item->review_comments): ?>
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="info-box feedback">
                                    <label>Review Feedback</label>
                                    <div class="content-box">
                                        <i class="bi bi-chat-dots"></i> <?= nl2br(esc($item->review_comments)) ?>
                                        <br><small class="text-muted">Reviewed on: <?= date('d M Y h:i A', strtotime($item->reviewed_at)) ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Action Buttons -->
                    <?php if ($item->status == 'pending'): ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="action-buttons">
                                    <button type="button" class="btn btn-success approve-btn" 
                                            data-type="<?= $type ?>" data-id="<?= $item->id ?>">
                                        <i class="bi bi-check-circle"></i> Approve Submission
                                    </button>
                                    <button type="button" class="btn btn-danger reject-btn" 
                                            data-type="<?= $type ?>" data-id="<?= $item->id ?>">
                                        <i class="bi bi-x-circle"></i> Reject Submission
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: #dc3545; color: white;">
                <h5 class="modal-title">Reject Submission</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejectComments" class="form-label">Reason for Rejection *</label>
                        <textarea class="form-control" id="rejectComments" name="comments" rows="4" required 
                                  placeholder="Please provide specific feedback on what needs to be corrected..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.info-box {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 1rem;
}

.info-box label {
    font-weight: 600;
    color: #002868;
    display: block;
    margin-bottom: 0.5rem;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-box p {
    margin: 0;
    color: #2c3e50;
}

.info-box.feedback {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
}

.content-box {
    background: white;
    border-radius: 8px;
    padding: 1rem;
    border: 1px solid #e9ecef;
    line-height: 1.6;
}

.stat-card-sm {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    padding: 1rem;
    text-align: center;
    border-left: 3px solid #002868;
}

.stat-card-sm.warning {
    border-left-color: #ffc107;
}

.stat-card-sm.success {
    border-left-color: #28a745;
}

.stat-card-sm.danger {
    border-left-color: #dc3545;
}

.stat-label-sm {
    display: block;
    font-size: 0.75rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.stat-value {
    display: block;
    font-size: 1.5rem;
    font-weight: bold;
    font-family: 'Playfair Display', serif;
    color: #2c3e50;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 1rem;
}

.action-buttons .btn {
    padding: 0.6rem 1.5rem;
    min-width: 180px;
}
</style>

<script>
let currentType = null;
let currentId = null;

document.querySelectorAll('.approve-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const type = this.dataset.type;
        const id = this.dataset.id;
        
        if (confirm('Are you sure you want to approve this submission?')) {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Approving...';
            
            fetch('<?= site_url('admin/reports/review/approve/') ?>' + type + '/' + id, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
                },
                body: new URLSearchParams({
                    'comments': ''
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '<?= site_url('admin/reports/review?type=') ?>' + type;
                } else {
                    alert(data.message);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-check-circle"></i> Approve Submission';
                }
            })
            .catch(error => {
                alert('An error occurred while approving.');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-circle"></i> Approve Submission';
            });
        }
    });
});

document.querySelectorAll('.reject-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        currentType = this.dataset.type;
        currentId = this.dataset.id;
        new bootstrap.Modal(document.getElementById('rejectModal')).show();
    });
});

document.getElementById('rejectForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const comments = document.getElementById('rejectComments').value;
    
    if (!comments) {
        alert('Please provide a reason for rejection.');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
    
    fetch('<?= site_url('admin/reports/review/reject/') ?>' + currentType + '/' + currentId, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
        },
        body: new URLSearchParams({
            'comments': comments
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '<?= site_url('admin/reports/review?type=') ?>' + currentType;
        } else {
            alert(data.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Confirm Rejection';
        }
    })
    .catch(error => {
        alert('An error occurred while rejecting.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Confirm Rejection';
    });
});
</script>

<?= $this->endSection() ?>