<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="welcome-icon">
                    <i class="bi bi-building"></i>
                </div>
                <div class="welcome-text">
                    <h2><?= esc($school->school_name) ?></h2>
                    <p>Welcome back, <?= session('username') ?>! Here's your school overview.</p>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <?php if ($active_year): ?>
                    <div class="active-year-badge">
                        <i class="bi bi-calendar-check"></i> Active Year: <?= $active_year->year_name ?>
                    </div>
                <?php else: ?>
                    <div class="warning-badge">
                        <i class="bi bi-exclamation-triangle"></i> No Active Academic Year
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards - Row 1 -->
    <div class="stats-grid">
        <div class="stat-card stat-schools">
            <div class="stat-card-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number"><?= number_format($stats['total_instructors'] ?? 0) ?></div>
                <div class="stat-card-label">Total Instructors</div>
            </div>
        </div>
        
        <div class="stat-card stat-students">
            <div class="stat-card-icon">
                <i class="bi bi-mortarboard"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number"><?= number_format($stats['total_students'] ?? 0) ?></div>
                <div class="stat-card-label">Total Students (Non-Promoted)</div>
            </div>
        </div>
        
        <div class="stat-card stat-current-instructors">
            <div class="stat-card-icon">
                <i class="bi bi-calendar"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number"><?= number_format($stats['current_year_instructors'] ?? 0) ?></div>
                <div class="stat-card-label">Instructors (<?= $active_year ? $active_year->year_name : 'Current Year' ?>)</div>
            </div>
        </div>
        
        <div class="stat-card stat-current-students">
            <div class="stat-card-icon">
                <i class="bi bi-book"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number"><?= number_format($stats['current_year_students'] ?? 0) ?></div>
                <div class="stat-card-label">Students (<?= $active_year ? $active_year->year_name : 'Current Year' ?>)</div>
            </div>
        </div>
    </div>
    
    <!-- Student Status Cards - Row 2 -->
    <div class="stats-grid mt-4">
        <div class="stat-card stat-failed">
            <div class="stat-card-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number"><?= number_format($stats['failed_students'] ?? 0) ?></div>
                <div class="stat-card-label">Failed</div>
            </div>
        </div>
        
        <div class="stat-card stat-expelled">
            <div class="stat-card-icon">
                <i class="bi bi-ban"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number"><?= number_format($stats['expelled_students'] ?? 0) ?></div>
                <div class="stat-card-label">Expelled</div>
            </div>
        </div>
        
        <div class="stat-card stat-dropped">
            <div class="stat-card-icon">
                <i class="bi bi-arrow-right-circle"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number"><?= number_format($stats['dropped_students'] ?? 0) ?></div>
                <div class="stat-card-label">Dropped</div>
            </div>
        </div>
        
        <div class="stat-card stat-not-promoted">
            <div class="stat-card-icon">
                <i class="bi bi-skip-forward-circle"></i>
            </div>
            <div class="stat-card-info">
                <div class="stat-card-number"><?= number_format($stats['not_promoted_students'] ?? 0) ?></div>
                <div class="stat-card-label">Not Promoted</div>
            </div>
        </div>
    </div>
    
    <!-- Recent Records -->
    <div class="recent-grid mt-4">
        <!-- Recent Instructors -->
        <div class="recent-card">
            <div class="recent-card-header">
                <i class="bi bi-clock-history"></i>
                <h5>Recent Instructors</h5>
            </div>
            <div class="recent-card-body">
                <?php if (empty($recent_instructors)): ?>
                    <div class="empty-state-small">
                        <i class="bi bi-people"></i>
                        <p>No instructors added yet.</p>
                        <a href="<?= site_url('school/instructors/import') ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-upload"></i> Import Instructors
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Qualification</th>
                                    <th>Added</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_instructors as $instructor): ?>
                                    <tr>
                                        <td><strong><?= esc($instructor->full_name) ?></strong></td>
                                        <td><?= $instructor->position ?? '—' ?></td>
                                        <td><?= $instructor->qualification ?? '—' ?></td>
                                        <td><?= date('d M Y', strtotime($instructor->created_at)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="view-all-link">
                        <a href="<?= site_url('school/instructors') ?>">View All Instructors →</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Students -->
        <div class="recent-card">
            <div class="recent-card-header">
                <i class="bi bi-clock-history"></i>
                <h5>Recent Students</h5>
            </div>
            <div class="recent-card-body">
                <?php if (empty($recent_students)): ?>
                    <div class="empty-state-small">
                        <i class="bi bi-mortarboard"></i>
                        <p>No students added yet.</p>
                        <a href="<?= site_url('school/students/import') ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-upload"></i> Import Students
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Class</th>
                                    <th>Remark</th>
                                    <th>Added</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_students as $student): ?>
                                    <tr>
                                        <td><strong><?= esc($student->student_name) ?></strong></td>
                                        <td><?= $student->class ?? '—' ?></td>
                                        <td>
                                            <span class="remark-badge remark-<?= strtolower($student->remark ?? 'not-promoted') ?>">
                                                <?= $student->remark ?? 'Not Promoted' ?>
                                            </span>
                                        </td>
                                        <td><?= date('d M Y', strtotime($student->created_at)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="view-all-link">
                        <a href="<?= site_url('school/students') ?>">View All Students →</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="quick-actions-card mt-4 mb-5">
        <div class="quick-actions-header">
            <i class="bi bi-lightning-charge"></i>
            <h5>Quick Actions</h5>
        </div>
        <div class="quick-actions-body">
            <div class="actions-grid">
                <a href="<?= site_url('school/instructors/import') ?>" class="action-item">
                    <div class="action-icon primary">
                        <i class="bi bi-upload"></i>
                    </div>
                    <span>Import Instructors</span>
                </a>
                <a href="<?= site_url('school/students/import') ?>" class="action-item">
                    <div class="action-icon success">
                        <i class="bi bi-upload"></i>
                    </div>
                    <span>Import Students</span>
                </a>
                <a href="<?= site_url('school/instructors') ?>" class="action-item">
                    <div class="action-icon info">
                        <i class="bi bi-people"></i>
                    </div>
                    <span>Manage Instructors</span>
                </a>
                <a href="<?= site_url('school/students') ?>" class="action-item">
                    <div class="action-icon secondary">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <span>Manage Students</span>
                </a>
                <a href="<?= site_url('school/statistics/permit') ?>" class="action-item">
                    <div class="action-icon warning">
                        <i class="bi bi-file-pdf"></i>
                    </div>
                    <span>Registration Permit</span>
                </a>
                <a href="<?= site_url('school/statistics/statistics') ?>" class="action-item">
                    <div class="action-icon dark">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <span>Annual Statistics</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Welcome Banner */
.welcome-banner {
    background: linear-gradient(135deg, #002868 0%, #BF0A30 100%);
    border-radius: 20px;
    padding: 1.5rem;
    color: white;
    margin-top: 1rem;
    display: flex;
    align-items: center;
}

.welcome-icon {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.15);
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    font-size: 1.8rem;
}

.welcome-text {
    display: inline-block;
}

.welcome-text h2 {
    margin: 0;
    font-size: 1.5rem;
}

.welcome-text p {
    margin: 0;
    opacity: 0.9;
}

.active-year-badge, .warning-badge {
    display: inline-block;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
}

.active-year-badge {
    background: rgba(255,255,255,0.2);
    color: white;
}

.warning-badge {
    background: #ffc107;
    color: #856404;
}

/* Statistics Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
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

.stat-schools .stat-card-icon {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.stat-students .stat-card-icon {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.stat-current-instructors .stat-card-icon {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.stat-current-students .stat-card-icon {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.stat-failed .stat-card-icon {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.stat-expelled .stat-card-icon {
    background: rgba(52, 58, 64, 0.1);
    color: #343a40;
}

.stat-dropped .stat-card-icon {
    background: rgba(253, 126, 20, 0.1);
    color: #fd7e14;
}

.stat-not-promoted .stat-card-icon {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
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

/* Recent Records Grid */
.recent-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}

.recent-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e9ecef;
    overflow: hidden;
}

.recent-card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1rem 1.25rem;
    border-bottom: 2px solid #BF0A30;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.recent-card-header i {
    color: #BF0A30;
    font-size: 1.2rem;
}

.recent-card-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
}

.recent-card-body {
    padding: 1rem;
}

/* Recent Table */
.recent-table {
    width: 100%;
    border-collapse: collapse;
}

.recent-table th {
    font-size: 0.7rem;
    font-weight: 600;
    color: #6c757d;
    padding: 0.5rem;
    border-bottom: 1px solid #e9ecef;
}

.recent-table td {
    font-size: 0.8rem;
    padding: 0.5rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.recent-table tr:hover td {
    background: #f8f9fa;
}

/* Remark Badges */
.remark-badge {
    display: inline-block;
    padding: 0.2rem 0.5rem;
    border-radius: 50px;
    font-size: 0.65rem;
    font-weight: 600;
}

.remark-failed {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.remark-expelled {
    background: rgba(52, 58, 64, 0.1);
    color: #343a40;
}

.remark-dropped {
    background: rgba(253, 126, 20, 0.1);
    color: #fd7e14;
}

.remark-not-promoted {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

/* View All Link */
.view-all-link {
    text-align: right;
    margin-top: 0.75rem;
    padding-top: 0.5rem;
    border-top: 1px solid #e9ecef;
}

.view-all-link a {
    font-size: 0.75rem;
    color: #002868;
    text-decoration: none;
}

.view-all-link a:hover {
    text-decoration: underline;
}

/* Empty State Small */
.empty-state-small {
    text-align: center;
    padding: 1.5rem;
}

.empty-state-small i {
    font-size: 2rem;
    color: #dee2e6;
    margin-bottom: 0.5rem;
}

.empty-state-small p {
    color: #6c757d;
    font-size: 0.8rem;
    margin-bottom: 0.75rem;
}

/* Quick Actions */
.quick-actions-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e9ecef;
    overflow: hidden;
}

.quick-actions-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1rem 1.25rem;
    border-bottom: 2px solid #BF0A30;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.quick-actions-header i {
    color: #BF0A30;
    font-size: 1.2rem;
}

.quick-actions-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
}

.quick-actions-body {
    padding: 1.25rem;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 1rem;
}

.action-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.2s ease;
    text-align: center;
}

.action-item:hover {
    transform: translateY(-3px);
    background: white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.action-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.action-icon.primary {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.action-icon.success {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.action-icon.info {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.action-icon.secondary {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.action-icon.warning {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.action-icon.dark {
    background: rgba(52, 58, 64, 0.1);
    color: #343a40;
}

.action-item span {
    font-size: 0.7rem;
    font-weight: 600;
    color: #2c3e50;
}

/* Responsive */
@media (max-width: 1200px) {
    .actions-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 992px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .recent-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .welcome-banner {
        flex-direction: column;
        text-align: center;
    }
    
    .welcome-icon {
        margin-right: 0;
        margin-bottom: 0.5rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .action-item {
        padding: 0.75rem;
    }
    
    .action-icon {
        width: 40px;
        height: 40px;
    }
}
</style>

<?= $this->endSection() ?>