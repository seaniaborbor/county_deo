<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Compose New Message
                    </h4>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('school/messages/store') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="recipients" class="form-label">Recipients *</label>
                            <select class="form-select <?= session('errors.recipients') ? 'is-invalid' : '' ?>" 
                                    id="recipients" name="recipients[]" multiple size="5" required>
                                <?php foreach ($recipients as $recipient): ?>
                                    <option value="<?= $recipient->id ?>">
                                        <?= esc($recipient->username) ?> (<?= esc($recipient->email) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Hold Ctrl/Cmd to select multiple recipients</small>
                            <?php if (session('errors.recipients')): ?>
                                <div class="invalid-feedback"><?= session('errors.recipients') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject *</label>
                            <input type="text" class="form-control <?= session('errors.subject') ? 'is-invalid' : '' ?>" 
                                   id="subject" name="subject" value="<?= old('subject') ?>" required>
                            <?php if (session('errors.subject')): ?>
                                <div class="invalid-feedback"><?= session('errors.subject') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control <?= session('errors.message') ? 'is-invalid' : '' ?>" 
                                      id="message" name="message" rows="10" required><?= old('message') ?></textarea>
                            <?php if (session('errors.message')): ?>
                                <div class="invalid-feedback"><?= session('errors.message') ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="send_email" name="send_email">
                            <label class="form-check-label" for="send_email">
                                <i class="bi bi-envelope"></i> Send email notification to recipients
                            </label>
                            <small class="d-block text-muted">Recipients will receive an email alert about this message.</small>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                            <a href="<?= site_url('school/messages') ?>" class="btn btn-secondary">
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