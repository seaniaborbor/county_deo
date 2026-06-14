<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-clock-history"></i> Audit Trail
                    </h4>
                    <div class="action-buttons">
                        <button type="button" class="action-btn clear" data-bs-toggle="modal" data-bs-target="#clearModal">
                            <i class="bi bi-trash"></i> Clear Old Logs
                        </button>
                        <button type="button" class="action-btn export" data-bs-toggle="modal" data-bs-target="#exportModal">
                            <i class="bi bi-download"></i> Export
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    
                    <!-- Statistics Cards -->
                    <div class="stats-summary">
                        <div class="stat-card stat-total">
                            <div class="stat-card-icon">
                                <i class="bi bi-database"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['total']) ?></div>
                                <div class="stat-card-label">Total Activities</div>
                            </div>
                        </div>
                        <div class="stat-card stat-today">
                            <div class="stat-card-icon">
                                <i class="bi bi-calendar-day"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['today']) ?></div>
                                <div class="stat-card-label">Today</div>
                            </div>
                        </div>
                        <div class="stat-card stat-week">
                            <div class="stat-card-icon">
                                <i class="bi bi-calendar-week"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['this_week']) ?></div>
                                <div class="stat-card-label">This Week</div>
                            </div>
                        </div>
                        <div class="stat-card stat-month">
                            <div class="stat-card-icon">
                                <i class="bi bi-calendar-month"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['this_month']) ?></div>
                                <div class="stat-card-label">This Month</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Filters Section -->
                    <div class="filter-section">
                        <form method="get" class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label">Action</label>
                                <select name="action" class="form-select">
                                    <option value="">All Actions</option>
                                    <?php foreach ($actions as $act): ?>
                                        <option value="<?= $act->action ?>" <?= ($filters['action'] ?? '') == $act->action ? 'selected' : '' ?>>
                                            <?= ucfirst($act->action) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Module</label>
                                <select name="module" class="form-select">
                                    <option value="">All Modules</option>
                                    <?php foreach ($modules as $mod): ?>
                                        <option value="<?= $mod->module ?>" <?= ($filters['module'] ?? '') == $mod->module ? 'selected' : '' ?>>
                                            <?= ucfirst($mod->module) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">User</label>
                                <select name="user_id" class="form-select">
                                    <option value="">All Users</option>
                                    <?php foreach ($users as $user): ?>
                                        <option value="<?= $user->id ?>" <?= ($filters['user_id'] ?? '') == $user->id ? 'selected' : '' ?>>
                                            <?= esc($user->username) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date From</label>
                                <input type="date" name="date_from" class="form-control" value="<?= $filters['date_from'] ?? '' ?>">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date To</label>
                                <input type="date" name="date_to" class="form-control" value="<?= $filters['date_to'] ?? '' ?>">
                            </div>
                            <div class="col-md-2 d-flex gap-2 align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-filter"></i> Filter
                                </button>
                                <a href="<?= site_url('admin/audit') ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-repeat"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Activity Summary Cards -->
                    <div class="activity-summary">
                        <div class="summary-card">
                            <div class="summary-header">Activities by Action</div>
                            <div class="summary-body">
                                <div class="summary-grid">
                                    <?php foreach ($stats['by_action'] as $action => $count): ?>
                                        <div class="summary-item">
                                            <span class="item-label"><?= ucfirst($action) ?></span>
                                            <span class="item-value badge-<?= $action ?>"><?= number_format($count) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="summary-card">
                            <div class="summary-header">Activities by Module</div>
                            <div class="summary-body">
                                <div class="summary-grid">
                                    <?php foreach ($stats['by_module'] as $module => $count): ?>
                                        <div class="summary-item">
                                            <span class="item-label"><?= ucfirst($module) ?></span>
                                            <span class="item-value badge-module"><?= number_format($count) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Audit Logs Table -->
                    <div class="table-responsive">
                        <table class="audit-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Module</th>
                                    <th>Description</th>
                                    <th>IP Address</th>
                                    <th>Timestamp</th>
                                    <th style="width: 50px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($audit_logs)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-clock-history fs-1 text-muted"></i>
                                            <p class="mt-2 mb-0">No audit logs found</p>
                                            <p class="small text-muted">Try adjusting your filters</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($audit_logs as $log): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= $log->id ?></td>
                                            <td>
                                                <div class="user-info">
                                                    <div class="user-avatar">
                                                        <i class="bi bi-person-circle"></i>
                                                    </div>
                                                    <div class="user-details">
                                                        <strong><?= esc($log->username ?? 'System') ?></strong>
                                                        <?php if ($log->email): ?>
                                                            <small><?= esc($log->email) ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <td>
    <?php 
        $icon = get_action_icon($log->action);
        $badgeClass = '';
        if ($log->action == 'create') $badgeClass = 'action-create';
        elseif ($log->action == 'update') $badgeClass = 'action-update';
        elseif ($log->action == 'delete') $badgeClass = 'action-delete';
        elseif ($log->action == 'login') $badgeClass = 'action-login';
        elseif ($log->action == 'upload') $badgeClass = 'action-upload';
        elseif ($log->action == 'export') $badgeClass = 'action-export';
        else $badgeClass = '';
    ?>
    <span class="action-badge <?= $badgeClass ?>">
        <i class="bi bi-<?= $icon ?>"></i> <?= ucfirst($log->action) ?>
    </span>
</td>
                                            </td>
                                            <td>
                                                <span class="module-badge"><?= ucfirst($log->module) ?></span>
                                            </td>
                                            <td class="description-cell"><?= esc($log->description) ?></td>
                                            <td><code class="ip-address"><?= $log->ip_address ?></code></td>
                                            <td>
                                                <div class="timestamp">
                                                    <i class="bi bi-clock"></i>
                                                    <?= date('d M Y h:i A', strtotime($log->created_at)) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('admin/audit/view/' . $log->id) ?>" class="view-btn" title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_count > $per_page): ?>
                        <div class="pagination-wrapper mt-4">
                            <?= isset($pager) ? $pager->makeLinks($current_page, $per_page, $total_count, 'default_full') : '' ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Clear Old Logs Modal -->
<div class="modal fade" id="clearModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= site_url('admin/audit/clear-old') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Clear Old Audit Logs</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Delete audit logs older than:</p>
                    <select name="days" class="form-select">
                        <option value="30">30 days</option>
                        <option value="60">60 days</option>
                        <option value="90" selected>90 days</option>
                        <option value="180">180 days</option>
                        <option value="365">1 year</option>
                    </select>
                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-exclamation-triangle"></i>
                        This action cannot be undone!
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Clear Logs</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= site_url('admin/audit/export') ?>" method="get">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Export Audit Logs</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Format</label>
                        <select name="format" class="form-select">
                            <option value="csv">CSV</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Action</label>
                        <select name="action" class="form-select">
                            <option value="">All Actions</option>
                            <?php foreach ($actions as $act): ?>
                                <option value="<?= $act->action ?>"><?= ucfirst($act->action) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Module</label>
                        <select name="module" class="form-select">
                            <option value="">All Modules</option>
                            <?php foreach ($modules as $mod): ?>
                                <option value="<?= $mod->module ?>"><?= ucfirst($mod->module) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date From</label>
                            <input type="date" name="date_from" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date To</label>
                            <input type="date" name="date_to" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Export</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 0.75rem;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 500;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
}

.action-btn.clear {
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
}

.action-btn.clear:hover {
    background: #BF0A30;
    color: white;
}

.action-btn.export {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.action-btn.export:hover {
    background: #28a745;
    color: white;
}

/* Statistics Cards */
.stats-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
}

.stat-card-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.stat-total .stat-card-icon {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.stat-today .stat-card-icon {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.stat-week .stat-card-icon {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.stat-month .stat-card-icon {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.stat-card-info {
    flex: 1;
}

.stat-card-number {
    font-size: 1.5rem;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
    color: #2c3e50;
    line-height: 1.2;
}

.stat-card-label {
    font-size: 0.7rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Filter Section */
.filter-section {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.form-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.form-select, .form-control {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

/* Activity Summary */
.activity-summary {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.summary-card {
    background: #f8f9fa;
    border-radius: 12px;
    overflow: hidden;
}

.summary-header {
    background: #e9ecef;
    padding: 0.75rem 1rem;
    font-weight: 600;
    font-size: 0.8rem;
    color: #2c3e50;
}

.summary-body {
    padding: 0.75rem;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem;
    background: white;
    border-radius: 8px;
}

.item-label {
    font-size: 0.75rem;
    color: #6c757d;
}

.item-value {
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0.2rem 0.5rem;
    border-radius: 20px;
}

.badge-create {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.badge-update {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.badge-delete {
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
}

.badge-login {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.badge-module {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

/* Audit Table */
.audit-table {
    width: 100%;
    border-collapse: collapse;
}

.audit-table th {
    background: #f8f9fa;
    padding: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.audit-table td {
    padding: 0.75rem;
    font-size: 0.8rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.audit-table tr:hover {
    background: #f8f9fa;
}

/* User Info */
.user-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.user-avatar {
    width: 32px;
    height: 32px;
    background: #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 0.9rem;
}

.user-details {
    display: flex;
    flex-direction: column;
}

.user-details strong {
    font-size: 0.8rem;
}

.user-details small {
    font-size: 0.65rem;
    color: #6c757d;
}

/* Action Badges */
.action-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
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

.action-upload {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.action-export {
    background: rgba(111, 66, 193, 0.1);
    color: #6f42c1;
}

/* Module Badge */
.module-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    background: #e9ecef;
    color: #495057;
}

/* Description Cell */
.description-cell {
    max-width: 250px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* IP Address */
.ip-address {
    background: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-family: monospace;
}

/* Timestamp */
.timestamp {
    font-size: 0.75rem;
    white-space: nowrap;
}

.timestamp i {
    color: #6c757d;
    margin-right: 0.25rem;
}

/* View Button */
.view-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background: #f8f9fa;
    color: #6c757d;
    transition: all 0.2s ease;
}

.view-btn:hover {
    background: #002868;
    color: white;
}

/* Pagination */
.pagination-wrapper .pagination {
    justify-content: center;
}

/* Modal */
.modal-header.bg-danger {
    background: linear-gradient(135deg, #BF0A30 0%, #8B0000 100%);
}

.modal-header.bg-success {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
}

/* Responsive */
@media (max-width: 992px) {
    .stats-summary {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .activity-summary {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .vintage-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .stats-summary {
        grid-template-columns: 1fr;
    }
    
    .audit-table {
        min-width: 900px;
    }
}
</style>

<script>
function getActionIcon(action) {
    const icons = {
        'login': 'box-arrow-in-right',
        'logout': 'box-arrow-right',
        'create': 'plus-circle',
        'update': 'pencil',
        'delete': 'trash',
        'upload': 'cloud-upload',
        'export': 'download',
        'import': 'upload',
        'view': 'eye'
    };
    return icons[action] || 'info-circle';
}

// Update action badges with icons after page load
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.action-badge').forEach(badge => {
        const action = badge.classList[1]?.replace('action-', '');
        if (action) {
            const icon = getActionIcon(action);
            if (!badge.querySelector('i')) {
                badge.innerHTML = `<i class="bi bi-${icon}"></i> ${badge.textContent}`;
            }
        }
    });
});
</script>

<?= $this->endSection() ?>