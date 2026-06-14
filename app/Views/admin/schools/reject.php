<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-x-circle"></i> Reject School Application
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>School:</strong> <?= esc($school->school_name) ?>
                    </div>
                    
                    <form action="<?= site_url('admin/schools/reject/' . $school->id) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="reason" class="form-label">Rejection Reason *</label>
                            <textarea class="form-control" id="reason" name="reason" rows="5" required 
                                      placeholder="Please provide a clear reason for rejecting this application..."></textarea>
                            <small class="text-muted">This reason will be sent to the school via email.</small>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-x-circle"></i> Reject Application
                            </button>
                            <a href="<?= site_url('admin/schools') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>