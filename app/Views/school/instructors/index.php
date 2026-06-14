<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-people"></i> Instructors
                    </h4>
                    <div class="action-buttons">
                        <a href="<?= site_url('school/instructors/import') ?>" class="btn btn-info btn-sm">
                            <i class="bi bi-upload"></i> Import CSV
                        </a>
                        <a href="<?= site_url('school/instructors/create') ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Add Instructor
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    
                    <!-- Academic Year Filter -->
                    <div class="filter-section">
                        <form method="get" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Filter by Academic Year</label>
                                <select name="academic_year" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Years</option>
                                    <?php foreach ($academic_years as $year): ?>
                                        <option value="<?= $year->id ?>" <?= ($current_academic_year ?? '') == $year->id ? 'selected' : '' ?>>
                                            <?= $year->year_name ?> <?= $year->is_active ? '(Active)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Statistics Row -->
                    <div class="stats-summary">
                        <div class="stat-card stat-total">
                            <div class="stat-card-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['total'] ?? 0) ?></div>
                                <div class="stat-card-label">Total Instructors</div>
                            </div>
                        </div>
                        <div class="stat-card stat-instructors">
                            <div class="stat-card-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_position']['Instructor'] ?? 0) ?></div>
                                <div class="stat-card-label">Instructors</div>
                            </div>
                        </div>
                        <div class="stat-card stat-principals">
                            <div class="stat-card-icon">
                                <i class="bi bi-star"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_position']['Principal'] ?? 0) ?></div>
                                <div class="stat-card-label">Principals</div>
                            </div>
                        </div>
                        <div class="stat-card stat-bachelor">
                            <div class="stat-card-icon">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_qualification']['Bachelor Degree'] ?? 0) ?></div>
                                <div class="stat-card-label">Bachelor Degree</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Instructors Table -->
                    <div class="table-responsive">
                        <table class="instructors-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Full Name</th>
                                    <th>Position</th>
                                    <th>Qualification</th>
                                    <th>Teaching Level</th>
                                    <th>Citizen ID</th>
                                    <th>Added Date</th>
                                    <th style="width: 80px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($instructors)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-people fs-1 text-muted"></i>
                                            <p class="mt-2 mb-0">No instructors found</p>
                                            <a href="<?= site_url('school/instructors/create') ?>" class="btn btn-sm btn-primary mt-2">Add Your First Instructor</a>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $counter = 1; ?>
                                    <?php foreach ($instructors as $instructor): ?>
                                        <?php $isVerified = ($instructor->verification_status ?? 'pending') === 'verified'; ?>
                                        <tr>
                                            <td class="fw-semibold"><?= $counter++ ?></td>
                                            <td>
                                                <div class="instructor-info">
                                                    <strong><?= esc($instructor->full_name) ?></strong>
                                                    <?php if ($isVerified): ?>
                                                        <span class="verified-badge"><i class="bi bi-patch-check"></i> Verified</span>
                                                    <?php endif; ?>
                                                    <?php if ($instructor->dob): ?>
                                                        <br><small class="text-muted"><i class="bi bi-calendar"></i> <?= date('d M Y', strtotime($instructor->dob)) ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($instructor->position): ?>
                                                    <span class="position-badge"><?= esc($instructor->position) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $instructor->qualification ?? '<span class="text-muted">—</span>' ?></td>
                                            <td><?= $instructor->teaching_level ?? '<span class="text-muted">—</span>' ?></td>
                                            <td><?= esc($instructor->citizen_id_number) ?? '<span class="text-muted">—</span>' ?></td>
                                            <td><?= date('d M Y', strtotime($instructor->created_at)) ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <?php if ($isVerified): ?>
                                                        <button type="button" class="action-btn locked" title="Verified by DEO; locked" disabled>
                                                            <i class="bi bi-lock"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <a href="<?= site_url('school/instructors/edit/' . $instructor->id) ?>" class="action-btn edit" title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <button type="button" class="action-btn delete delete-btn" 
                                                                data-id="<?= $instructor->id ?>" 
                                                                data-name="<?= esc($instructor->full_name) ?>" title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteInstructorName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<style>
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

.form-select {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-select:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
}

/* Statistics Summary */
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

.stat-instructors .stat-card-icon {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.stat-principals .stat-card-icon {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.stat-bachelor .stat-card-icon {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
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

/* Instructors Table */
.instructors-table {
    width: 100%;
    border-collapse: collapse;
}

.instructors-table th {
    background: #f8f9fa;
    padding: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.instructors-table td {
    padding: 0.75rem;
    font-size: 0.85rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.instructors-table tr:hover {
    background: #f8f9fa;
}

/* Position Badge */
.position-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 500;
    background: #e9ecef;
    color: #495057;
}

.verified-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    margin-left: 0.5rem;
    padding: 0.15rem 0.5rem;
    border-radius: 50px;
    background: rgba(40, 167, 69, 0.12);
    color: #198754;
    font-size: 0.65rem;
    font-weight: 700;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.25rem;
}

.action-btn {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    background: #f8f9fa;
    color: #6c757d;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}

.action-btn:hover {
    transform: translateY(-2px);
}

.action-btn.edit:hover {
    background: #002868;
    color: white;
}

.action-btn.delete:hover {
    background: #BF0A30;
    color: white;
}

.action-btn.locked,
.action-btn.locked:hover {
    background: rgba(108, 117, 125, 0.14);
    color: #6c757d;
    cursor: not-allowed;
    transform: none;
}

/* Empty State */
.text-center.py-5 {
    background: #f8f9fa;
    border-radius: 12px;
}

/* Modal */
.modal-header.bg-danger {
    background: linear-gradient(135deg, #BF0A30 0%, #8B0000 100%);
}

/* Responsive */
@media (max-width: 992px) {
    .stats-summary {
        grid-template-columns: repeat(2, 1fr);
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
    
    .instructors-table {
        min-width: 700px;
    }
}
</style>

<script>
    let deleteId = null;
    let deleteModal = null;
    
    document.addEventListener('DOMContentLoaded', function() {
        deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    });
    
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            deleteId = this.dataset.id;
            document.getElementById('deleteInstructorName').textContent = this.dataset.name;
            deleteModal.show();
        });
    });
    
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (deleteId) {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';
            
            fetch('<?= site_url('school/instructors/delete/') ?>' + deleteId, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = 'Delete';
                
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                btn.disabled = false;
                btn.innerHTML = 'Delete';
                alert('An error occurred while deleting.');
                console.error('Error:', error);
            });
        }
    });
</script>

<?= $this->endSection() ?>
