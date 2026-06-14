<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-graph-up"></i> School Reports
                    </h4>
                </div>
                <div class="card-body">
                    
                    <!-- Statistics Summary -->
                    <div class="stats-summary">
                        <div class="stat-card stat-instructors">
                            <div class="stat-card-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($total_instructors ?? 0) ?></div>
                                <div class="stat-card-label">Total Instructors</div>
                            </div>
                        </div>
                        <div class="stat-card stat-students">
                            <div class="stat-card-icon">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($total_students ?? 0) ?></div>
                                <div class="stat-card-label">Total Students</div>
                            </div>
                        </div>
                        <div class="stat-card stat-year">
                            <div class="stat-card-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= $active_year ? $active_year->year_name : 'N/A' ?></div>
                                <div class="stat-card-label">Active Academic Year</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Report Cards -->
                    <div class="reports-grid">
                        <div class="report-card report-instructors">
                            <div class="report-card-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="report-card-content">
                                <h5>Instructors Report</h5>
                                <p>View all instructors by academic year with detailed information including positions, qualifications, and teaching levels.</p>
                                <a href="<?= site_url('school/reports/instructors') ?>" class="report-link">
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
                                <p>View non-promoted students with filters by academic year and remark status including photos.</p>
                                <a href="<?= site_url('school/reports/students') ?>" class="report-link">
                                    View Report <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="report-card report-summary">
                            <div class="report-card-icon">
                                <i class="bi bi-file-text"></i>
                            </div>
                            <div class="report-card-content">
                                <h5>School Summary</h5>
                                <p>Complete school statistics report including instructor breakdown and student status overview.</p>
                                <a href="<?= site_url('school/reports/summary') ?>" class="report-link">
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
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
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

.stat-instructors .stat-card-icon {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.stat-students .stat-card-icon {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.stat-year .stat-card-icon {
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
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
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
    margin-bottom: 1rem;
    font-size: 2rem;
}

.report-instructors .report-card-icon {
    background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
    color: white;
}

.report-students .report-card-icon {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    color: white;
}

.report-summary .report-card-icon {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
    color: white;
}

.report-card-content {
    flex: 1;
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
    padding: 0.5rem 1rem;
    border-radius: 8px;
}

.report-instructors .report-link {
    color: #002868;
    background: rgba(0, 40, 104, 0.1);
}

.report-students .report-link {
    color: #28a745;
    background: rgba(40, 167, 69, 0.1);
}

.report-summary .report-link {
    color: #e0a800;
    background: rgba(255, 193, 7, 0.1);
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
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
    }
    
    .reports-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
}

@media (max-width: 768px) {
    .stats-summary {
        grid-template-columns: 1fr;
    }
    
    .reports-grid {
        grid-template-columns: 1fr;
    }
    
    .report-card {
        padding: 1rem;
    }
    
    .stat-card {
        padding: 0.75rem;
    }
    
    .stat-card-number {
        font-size: 1.2rem;
    }
}
</style>

<?= $this->endSection() ?>