<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-calendar3"></i> Academic Years
                    </h4>
                    <?php if (has_permission('academic_year.create')): ?>
                        <a href="<?= site_url('admin/academic-years/create') ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Add New Year
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    
                    <!-- Active Year Alert -->
                    <?php if ($active_year): ?>
                        <div class="active-year-alert">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>
                                <strong>Active Academic Year:</strong> <?= esc($active_year->year_name) ?>
                                <span>(<?= date('d M Y', strtotime($active_year->start_date)) ?> - <?= date('d M Y', strtotime($active_year->end_date)) ?>)</span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="warning-alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <div>
                                <strong>No Active Academic Year!</strong> Please activate an academic year.
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Academic Years Table -->
                    <div class="table-responsive">
                        <table class="table academic-years-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Year Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Instructors</th>
                                    <th>Students</th>
                                    <th style="width: 160px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($years)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <i class="bi bi-calendar fs-1 text-muted"></i>
                                            <p class="mt-2 mb-0">No academic years found</p>
                                            <a href="<?= site_url('admin/academic-years/create') ?>" class="btn btn-sm btn-primary mt-2">Add First Year</a>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($years as $year): ?>
                                        <tr class="<?= $year->is_active ? 'active-year-row' : '' ?>">
                                            <td class="fw-semibold"><?= $year->id ?></td>
                                            <td>
                                                <strong><?= esc($year->year_name) ?></strong>
                                            </td>
                                            <td><?= date('d M Y', strtotime($year->start_date)) ?></td>
                                            <td><?= date('d M Y', strtotime($year->end_date)) ?></td>
                                            <td>
                                                <?php
                                                $start = new DateTime($year->start_date);
                                                $end = new DateTime($year->end_date);
                                                $diff = $start->diff($end);
                                                echo $diff->days . ' days';
                                                ?>
                                            </td>
                                            <td>
                                                <?php if ($year->is_active): ?>
                                                    <span class="status-badge status-active">
                                                        <i class="bi bi-check-circle"></i> Active
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-badge status-inactive">
                                                        <i class="bi bi-circle"></i> Inactive
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="count-badge count-instructors">
                                                    <?= number_format($year->instructor_count ?? 0) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="count-badge count-students">
                                                    <?= number_format($year->student_count ?? 0) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <?php if (!$year->is_active && has_permission('academic_year.activate')): ?>
                                                        <a href="<?= site_url('admin/academic-years/activate/' . $year->id) ?>" 
                                                           class="action-btn activate" 
                                                           onclick="return confirm('Activate this academic year? This will deactivate all others.')"
                                                           title="Activate">
                                                            <i class="bi bi-play-fill"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($year->is_active && has_permission('academic_year.edit')): ?>
                                                        <a href="<?= site_url('admin/academic-years/deactivate/' . $year->id) ?>" 
                                                           class="action-btn deactivate"
                                                           onclick="return confirm('Deactivate this academic year?')"
                                                           title="Deactivate">
                                                            <i class="bi bi-pause-fill"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (has_permission('academic_year.edit')): ?>
                                                        <a href="<?= site_url('admin/academic-years/edit/' . $year->id) ?>" 
                                                           class="action-btn edit" title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (has_permission('academic_year.delete') && !$year->is_active && $year->instructor_count == 0 && $year->student_count == 0): ?>
                                                        <button type="button" 
                                                                class="action-btn delete delete-btn"
                                                                data-id="<?= $year->id ?>"
                                                                data-name="<?= esc($year->year_name) ?>"
                                                                title="Delete">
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
                <p>Are you sure you want to delete <strong id="deleteYearName"></strong>?</p>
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
/* Alerts */
.active-year-alert {
    background: #d4edda;
    border-left: 4px solid #28a745;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.active-year-alert i {
    color: #28a745;
    font-size: 1.2rem;
}

.active-year-alert div {
    flex: 1;
}

.active-year-alert strong {
    color: #155724;
}

.active-year-alert span {
    color: #155724;
    opacity: 0.8;
}

.warning-alert {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.warning-alert i {
    color: #ffc107;
    font-size: 1.2rem;
}

.warning-alert strong {
    color: #856404;
}

/* Table */
.academic-years-table th {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: #f8f9fa;
    border-bottom: 2px solid #e9ecef;
}

.academic-years-table td {
    vertical-align: middle;
    font-size: 0.85rem;
    padding: 0.75rem;
}

.active-year-row {
    background: rgba(40, 167, 69, 0.03);
    border-left: 3px solid #28a745;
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

.status-active {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.status-inactive {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

/* Count Badges */
.count-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.count-instructors {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.count-students {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.25rem;
    flex-wrap: wrap;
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

.action-btn.activate:hover {
    background: #28a745;
    color: white;
}

.action-btn.deactivate:hover {
    background: #ffc107;
    color: white;
}

.action-btn.edit:hover {
    background: #002868;
    color: white;
}

.action-btn.delete:hover {
    background: #BF0A30;
    color: white;
}

/* Modal */
.modal-header.bg-danger {
    background: linear-gradient(135deg, #BF0A30 0%, #8B0000 100%);
}

/* Empty State */
.text-center.py-5 {
    background: #f8f9fa;
    border-radius: 12px;
}

/* Responsive */
@media (max-width: 768px) {
    .academic-years-table {
        min-width: 800px;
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
            document.getElementById('deleteYearName').textContent = this.dataset.name;
            deleteModal.show();
        });
    });
    
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (deleteId) {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';
            
            fetch('<?= site_url('admin/academic-years/delete/') ?>' + deleteId, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                    btn.disabled = false;
                    btn.innerHTML = 'Delete';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while deleting.');
                btn.disabled = false;
                btn.innerHTML = 'Delete';
            });
        }
    });
</script>

<?= $this->endSection() ?>