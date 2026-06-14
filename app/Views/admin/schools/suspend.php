<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-pause-circle"></i> Suspend School
                    </h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>School:</strong> <?= esc($school->school_name) ?>
                    </div>
                    
                    <form action="<?= site_url('admin/schools/suspend/' . $school->id) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="reason" class="form-label">Suspension Reason *</label>
                            <textarea class="form-control" id="reason" name="reason" rows="5" required 
                                      placeholder="Please provide a reason for suspending this school..."></textarea>
                            <small class="text-muted">This reason will be sent to the school via email.</small>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-pause-circle"></i> Suspend School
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