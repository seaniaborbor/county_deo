<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-file-earmark-text"></i> <?= $title ?>
                    </h4>
                    <a href="<?= site_url('admin/reports/review/export/' . $type) ?>" class="export-btn csv">
                        <i class="bi bi-download"></i> Export CSV
                    </a>
                </div>
                <div class="card-body">
                    
                    <!-- Status Tabs -->
                    <div class="status-tabs p-5">
                        <a href="<?= site_url('admin/reports/review?type=' . $type) ?>" 
                           class="tab-item <?= empty($current_status) ? 'active' : '' ?>">
                            <i class="bi bi-grid-3x3-gap-fill"></i> All
                            <span class="tab-count"><?= count($items) ?></span>
                        </a>
                        <a href="<?= site_url('admin/reports/review?type=' . $type . '&status=pending') ?>" 
                           class="tab-item <?= $current_status == 'pending' ? 'active' : '' ?>">
                            <i class="bi bi-clock-history"></i> Pending
                        </a>
                        <a href="<?= site_url('admin/reports/review?type=' . $type . '&status=approved') ?>" 
                           class="tab-item <?= $current_status == 'approved' ? 'active' : '' ?>">
                            <i class="bi bi-check-circle"></i> Approved
                        </a>
                        <a href="<?= site_url('admin/reports/review?type=' . $type . '&status=rejected') ?>" 
                           class="tab-item <?= $current_status == 'rejected' ? 'active' : '' ?>">
                            <i class="bi bi-x-circle"></i> Rejected
                        </a>
                    </div>
                    
                    <!-- Reports Table -->
                    <div class="table-responsive">
                        <table class="review-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>School</th>
                                    <th>Academic Year</th>
                                    <th>Submission Date</th>
                                    <th>Status</th>
                                    <th style="width: 100px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($items)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="bi bi-inbox fs-1 text-muted"></i>
                                            <p class="mt-2 mb-0">No submissions found</p>
                                            <p class="small text-muted">All submissions will appear here</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($items as $item): ?>
                                        <tr class="status-<?= $item->status ?>">
                                            <td class="fw-semibold">#<?= $item->id ?></td>
                                            <td>
                                                <strong><?= esc($item->school_name) ?></strong>
                                            </td>
                                            <td>
                                                <?php
                                                    $year = array_filter($academic_years, function($y) use ($item) {
                                                        return $y->id == $item->academic_year_id;
                                                    });
                                                    $year = reset($year);
                                                    echo $year ? $year->year_name : '<span class="text-muted">—</span>';
                                                ?>
                                            </td>
                                            <td>
                                                <i class="bi bi-calendar"></i>
                                                <?= date('d M Y', strtotime($item->submission_date ?? $item->created_at)) ?>
                                            </td>
                                            <td>
                                                <?php if ($item->status == 'approved'): ?>
                                                    <span class="status-badge status-approved">
                                                        <i class="bi bi-check-circle"></i> Approved
                                                    </span>
                                                <?php elseif ($item->status == 'rejected'): ?>
                                                    <span class="status-badge status-rejected">
                                                        <i class="bi bi-x-circle"></i> Rejected
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-badge status-pending">
                                                        <i class="bi bi-clock"></i> Pending
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('admin/reports/review/view/' . $type . '/' . $item->id) ?>" 
                                                   class="action-btn review" title="Review Submission">
                                                    <i class="bi bi-eye"></i> Review
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Export Button */
.export-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.35rem 0.75rem;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.export-btn:hover {
    background: #28a745;
    color: white;
}

/* Status Tabs */
.status-tabs {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #e9ecef;
}

.tab-item {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
    text-decoration: none;
    color: #6c757d;
    transition: all 0.2s ease;
}

.tab-item:hover {
    background: #f8f9fa;
    color: #2c3e50;
}

.tab-item.active {
    background: #002868;
    color: white;
}

.tab-count {
    background: rgba(255,255,255,0.2);
    padding: 0.1rem 0.4rem;
    border-radius: 20px;
    font-size: 0.65rem;
}

.tab-item.active .tab-count {
    background: rgba(255,255,255,0.2);
}

/* Review Table */
.review-table {
    width: 100%;
    border-collapse: collapse;
}

.review-table th {
    background: #f8f9fa;
    padding: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.review-table td {
    padding: 0.75rem;
    font-size: 0.85rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.review-table tr:hover {
    background: #f8f9fa;
}

/* Row status styling */
tr.status-pending {
    border-left: 3px solid #ffc107;
}

tr.status-approved {
    border-left: 3px solid #28a745;
}

tr.status-rejected {
    border-left: 3px solid #dc3545;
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

.status-approved {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.status-rejected {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.status-pending {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

/* Action Button */
.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.6rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
    background: #f8f9fa;
    color: #6c757d;
}

.action-btn.review:hover {
    background: #002868;
    color: white;
}

/* Empty State */
.text-center.py-5 {
    background: #f8f9fa;
    border-radius: 12px;
}

/* Responsive */
@media (max-width: 768px) {
    .vintage-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .status-tabs {
        overflow-x: auto;
        flex-wrap: nowrap;
        padding-bottom: 0.5rem;
    }
    
    .tab-item {
        white-space: nowrap;
    }
    
    .review-table {
        min-width: 600px;
    }
}
</style>

<?= $this->endSection() ?>