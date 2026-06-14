<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-graph-up"></i> Report Center
                    </h4>
                </div>
                <div class="card-body p-5">
                    
                    <!-- Statistics Summary -->
                    <div class="stats-summary">
                        <div class="stat-summary-card stat-schools">
                            <div class="stat-summary-icon">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="stat-summary-info">
                                <div class="stat-summary-number"><?= number_format($total_schools) ?></div>
                                <div class="stat-summary-label">Total Schools</div>
                            </div>
                        </div>
                        <div class="stat-summary-card stat-instructors">
                            <div class="stat-summary-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stat-summary-info">
                                <div class="stat-summary-number"><?= number_format($total_instructors) ?></div>
                                <div class="stat-summary-label">Total Instructors</div>
                            </div>
                        </div>
                        <div class="stat-summary-card stat-students">
                            <div class="stat-summary-icon">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                            <div class="stat-summary-info">
                                <div class="stat-summary-number"><?= number_format($total_students) ?></div>
                                <div class="stat-summary-label">Total Students</div>
                            </div>
                        </div>
                        <div class="stat-summary-card stat-active-year">
                            <div class="stat-summary-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="stat-summary-info">
                                <div class="stat-summary-number"><?= $active_year ? esc($active_year->year_name) : 'N/A' ?></div>
                                <div class="stat-summary-label">Active Year</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Report Cards -->
                    <div class="reports-grid">
                        <div class="report-card report-schools">
                            <div class="report-card-icon">
                                <i class="bi bi-building"></i>
                            </div>
                            <div class="report-card-content">
                                <h5>Schools Report</h5>
                                <p>View all registered schools with status filters</p>
                                <a href="<?= site_url('admin/reports/schools') ?>" class="report-link">
                                    View Report <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="report-card report-instructors">
                            <div class="report-card-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="report-card-content">
                                <h5>Instructors Report</h5>
                                <p>View instructors by school and academic year</p>
                                <a href="<?= site_url('admin/reports/instructors') ?>" class="report-link">
                                    View Report <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="report-card report-students">
                            <div class="report-card-icon">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                            <div class="report-card-content">
                                <h5>Students Report</h5>
                                <p>View non-promoted students with filters</p>
                                <a href="<?= site_url('admin/reports/students') ?>" class="report-link">
                                    View Report <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Statistics Summary */
.stats-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-summary-card {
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

.stat-summary-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
}

.stat-summary-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.stat-schools .stat-summary-icon {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.stat-instructors .stat-summary-icon {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.stat-students .stat-summary-icon {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.stat-active-year .stat-summary-icon {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.stat-summary-info {
    flex: 1;
}

.stat-summary-number {
    font-size: 1.5rem;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
    color: #2c3e50;
    line-height: 1.2;
}

.stat-summary-label {
    font-size: 0.7rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Reports Grid */
.reports-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}

.report-card {
    background: white;
    border-radius: 20px;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.report-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}

.report-card-icon {
    width: 70px;
    height: 70px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 2rem;
}

.report-schools .report-card-icon {
    background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
    color: white;
}

.report-instructors .report-card-icon {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    color: white;
}

.report-students .report-card-icon {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
    color: white;
}

.report-card h5 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #2c3e50;
}

.report-card p {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.report-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
}

.report-schools .report-link {
    color: #002868;
}

.report-instructors .report-link {
    color: #28a745;
}

.report-students .report-link {
    color: #ffc107;
}

.report-link i {
    transition: transform 0.2s ease;
}

.report-link:hover i {
    transform: translateX(4px);
}

.report-link:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 992px) {
    .stats-summary {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .reports-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .stats-summary {
        grid-template-columns: 1fr;
    }
    
    .reports-grid {
        grid-template-columns: 1fr;
    }
    
    .stat-summary-card {
        padding: 0.75rem;
    }
    
    .stat-summary-number {
        font-size: 1.2rem;
    }
    
    .report-card {
        padding: 1rem;
    }
}
</style>

<?= $this->endSection() ?>