<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-file-text"></i> Audit Log Details
                    </h4>
                    <span class="header-badge">ID: #<?= $log->id ?></span>
                </div>
                <div class="card-body p-4">
                    
                    <!-- Two Column Info Grid -->
                    <div class="info-grid">
                        <!-- Left Column -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <i class="bi bi-info-circle"></i>
                                <h5>Basic Information</h5>
                            </div>
                            <div class="info-card-body">
                                <div class="info-row">
                                    <span class="info-label">Log ID:</span>
                                    <span class="info-value">#<?= $log->id ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">User:</span>
                                    <span class="info-value">
                                        <?php if ($log->username): ?>
                                            <div class="user-info">
                                                <div class="user-avatar">
                                                    <i class="bi bi-person-circle"></i>
                                                </div>
                                                <div>
                                                    <strong><?= esc($log->username) ?></strong>
                                                    <br><small class="text-muted"><?= esc($log->email) ?></small>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">System / Unknown</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Action:</span>
                                    <span class="info-value">
                                        <?php 
                                            $badgeClass = 'action-secondary';
                                            $icon = 'info-circle';
                                            if ($log->action == 'create') {
                                                $badgeClass = 'action-create';
                                                $icon = 'plus-circle';
                                            } elseif ($log->action == 'update') {
                                                $badgeClass = 'action-update';
                                                $icon = 'pencil';
                                            } elseif ($log->action == 'delete') {
                                                $badgeClass = 'action-delete';
                                                $icon = 'trash';
                                            } elseif ($log->action == 'login') {
                                                $badgeClass = 'action-login';
                                                $icon = 'box-arrow-in-right';
                                            } elseif ($log->action == 'logout') {
                                                $badgeClass = 'action-logout';
                                                $icon = 'box-arrow-right';
                                            } elseif ($log->action == 'upload') {
                                                $badgeClass = 'action-upload';
                                                $icon = 'cloud-upload';
                                            } elseif ($log->action == 'export') {
                                                $badgeClass = 'action-export';
                                                $icon = 'download';
                                            }
                                        ?>
                                        <span class="action-badge <?= $badgeClass ?>">
                                            <i class="bi bi-<?= $icon ?>"></i> <?= ucfirst($log->action) ?>
                                        </span>
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Module:</span>
                                    <span class="info-value">
                                        <span class="module-badge"><?= ucfirst($log->module) ?></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Column -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <i class="bi bi-geo-alt"></i>
                                <h5>Technical Details</h5>
                            </div>
                            <div class="info-card-body">
                                <div class="info-row">
                                    <span class="info-label">Record ID:</span>
                                    <span class="info-value"><?= $log->record_id ?? '<span class="text-muted">—</span>' ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">IP Address:</span>
                                    <span class="info-value"><code class="ip-address"><?= $log->ip_address ?? '—' ?></code></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Timestamp:</span>
                                    <span class="info-value">
                                        <div class="timestamp">
                                            <i class="bi bi-calendar"></i> <?= date('d F Y', strtotime($log->created_at)) ?>
                                            <br>
                                            <i class="bi bi-clock"></i> <?= date('h:i:s A', strtotime($log->created_at)) ?>
                                        </div>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Agent Section -->
                    <div class="info-card mt-4">
                        <div class="info-card-header">
                            <i class="bi bi-browser-chrome"></i>
                            <h5>User Agent</h5>
                        </div>
                        <div class="info-card-body">
                            <div class="user-agent">
                                <i class="bi bi-window"></i>
                                <code><?= esc($log->user_agent ?? 'N/A') ?></code>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Description Section -->
                    <div class="info-card mt-4">
                        <div class="info-card-header">
                            <i class="bi bi-chat-text"></i>
                            <h5>Description</h5>
                        </div>
                        <div class="info-card-body">
                            <div class="description-content">
                                <?= esc($log->description) ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="text-center mt-4">
                        <a href="<?= site_url('admin/audit') ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-left"></i> Back to Audit Logs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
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

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
    margin-bottom: 1rem;
}

/* Info Card */
.info-card {
    background: #f8f9fa;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e9ecef;
}

.info-card-header {
    background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
    padding: 0.75rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-card-header i {
    color: #002868;
    font-size: 1rem;
}

.info-card-header h5 {
    margin: 0;
    font-size: 0.85rem;
    font-weight: 600;
    color: #2c3e50;
}

.info-card-body {
    padding: 1rem;
}

/* Info Row */
.info-row {
    display: flex;
    margin-bottom: 0.75rem;
    font-size: 0.85rem;
}

.info-row:last-child {
    margin-bottom: 0;
}

.info-label {
    width: 35%;
    font-weight: 600;
    color: #6c757d;
}

.info-value {
    width: 65%;
    color: #2c3e50;
}

/* User Info */
.user-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.user-avatar {
    width: 36px;
    height: 36px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 1rem;
}

/* Action Badges */
.action-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.action-create {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.action-update {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.action-delete {
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
}

.action-login {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.action-logout {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.action-upload {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.action-export {
    background: rgba(111, 66, 193, 0.1);
    color: #6f42c1;
}

.action-secondary {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

/* Module Badge */
.module-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    background: #e9ecef;
    color: #495057;
}

/* IP Address */
.ip-address {
    background: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-family: monospace;
}

/* Timestamp */
.timestamp {
    line-height: 1.5;
}

.timestamp i {
    color: #6c757d;
    width: 20px;
}

/* User Agent */
.user-agent {
    background: white;
    border-radius: 8px;
    padding: 0.75rem;
    font-family: monospace;
    font-size: 0.75rem;
    color: #6c757d;
    word-break: break-all;
}

.user-agent i {
    color: #002868;
    margin-right: 0.5rem;
}

/* Description Content */
.description-content {
    background: white;
    border-radius: 8px;
    padding: 1rem;
    min-height: 100px;
    line-height: 1.6;
    color: #2c3e50;
}

/* Buttons */
.btn-primary {
    background: #002868;
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1.5rem;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-primary:hover {
    background: #001a4d;
    transform: translateY(-1px);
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
    
    .info-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .info-row {
        flex-direction: column;
    }
    
    .info-label {
        width: 100%;
        margin-bottom: 0.25rem;
    }
    
    .info-value {
        width: 100%;
    }
    
    .user-info {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<?= $this->endSection() ?>