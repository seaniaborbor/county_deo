<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-building"></i> <?= $report_title ?>
                    </h4>
                    <div class="export-buttons">
                        <a href="<?= site_url('admin/reports/schools?format=pdf&status=' . ($status ?? '')) ?>" class="export-btn pdf" title="Export as PDF">
                            <i class="bi bi-file-pdf"></i> PDF
                        </a>
                        <a href="<?= site_url('admin/reports/schools?format=excel&status=' . ($status ?? '')) ?>" class="export-btn excel" title="Export as Excel">
                            <i class="bi bi-file-excel"></i> Excel
                        </a>
                        <a href="<?= site_url('admin/reports/schools?format=csv&status=' . ($status ?? '')) ?>" class="export-btn csv" title="Export as CSV">
                            <i class="bi bi-file-text"></i> CSV
                        </a>
                        <button onclick="window.print()" class="export-btn print" title="Print">
                            <i class="bi bi-printer"></i> Print
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    
                    <!-- Report Info -->
                    <div class="report-info">
                        <div class="info-item">
                            <i class="bi bi-calendar"></i>
                            <span><strong>Generated:</strong> <?= $generated_date ?></span>
                        </div>
                        <div class="info-item">
                            <i class="bi bi-database"></i>
                            <span><strong>Total Records:</strong> <?= number_format($total_records) ?></span>
                        </div>
                        <?php if ($status): ?>
                            <div class="info-item">
                                <i class="bi bi-funnel"></i>
                                <span><strong>Filter:</strong> <?= ucfirst($status) ?> Schools</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Schools Table -->
                    <div class="table-responsive">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>School Name</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Principal</th>
                                    <th>District</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($schools as $school): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= $school->id ?></td>
                                        <td><?= esc($school->school_name) ?></td>
                                        <td><span class="type-badge"><?= $school->school_type ?></span></td>
                                        <td><span class="type-badge"><?= esc($school->category ?? 'Others') ?></span></td>
                                        <td><?= esc($school->principal_name) ?: '—' ?></td>
                                        <td><?= esc($school->district) ?: '—' ?></td>
                                        <td>
                                            <?php if ($school->status == 'approved'): ?>
                                                <span class="status-badge status-approved">Approved</span>
                                            <?php elseif ($school->status == 'pending'): ?>
                                                <span class="status-badge status-pending">Pending</span>
                                            <?php else: ?>
                                                <span class="status-badge status-suspended">Suspended</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d M Y', strtotime($school->created_at)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if (empty($schools)): ?>
                        <div class="empty-report">
                            <i class="bi bi-building fs-1 text-muted"></i>
                            <p>No schools found matching the criteria.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Export Buttons */
.export-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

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
    border: none;
    cursor: pointer;
}

.export-btn.pdf {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.export-btn.pdf:hover {
    background: #dc3545;
    color: white;
}

.export-btn.excel {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.export-btn.excel:hover {
    background: #28a745;
    color: white;
}

.export-btn.csv {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.export-btn.csv:hover {
    background: #17a2b8;
    color: white;
}

.export-btn.print {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.export-btn.print:hover {
    background: #6c757d;
    color: white;
}

/* Report Info */
.report-info {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1rem;
    display: flex;
    gap: 2rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
}

.info-item i {
    color: #002868;
    font-size: 1rem;
}

/* Report Table */
.report-table {
    width: 100%;
    border-collapse: collapse;
}

.report-table th {
    background: #f8f9fa;
    padding: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.report-table td {
    padding: 0.75rem;
    font-size: 0.85rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.report-table tr:hover {
    background: #f8f9fa;
}

/* Type Badge */
.type-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 500;
    background: #e9ecef;
    color: #495057;
}

/* Status Badges */
.status-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.status-approved {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.status-pending {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.status-suspended {
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
}

/* Empty State */
.empty-report {
    text-align: center;
    padding: 3rem;
    background: #f8f9fa;
    border-radius: 12px;
    margin-top: 1rem;
}

.empty-report i {
    font-size: 3rem;
    color: #dee2e6;
    margin-bottom: 0.5rem;
}

.empty-report p {
    color: #6c757d;
    margin: 0;
}

/* Print Styles */
@media print {
    .export-buttons,
    .vintage-card-header .export-buttons,
    .btn {
        display: none !important;
    }
    
    .vintage-card {
        box-shadow: none !important;
        border: 1px solid #dee2e6;
    }
    
    .report-info {
        background: none;
        border: 1px solid #dee2e6;
    }
    
    .report-table th {
        background: #f8f9fa;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .vintage-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .export-buttons {
        width: 100%;
        justify-content: flex-start;
    }
    
    .report-info {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .report-table {
        min-width: 600px;
    }
}
</style>

<?= $this->endSection() ?>
