<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-building"></i> Schools Management
                    </h4>
                    <a href="<?= site_url('admin/schools/create') ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Register School
                    </a>
                </div>
                <div class="card-body">
                    
                    <!-- Status Filters -->
                    <div class="filters-wrapper mb-4 px-3">
                        <div class="filter-items">
                            <a href="<?= site_url('admin/schools') ?>" class="filter-item <?= $current_status == '' ? 'active' : '' ?>">
                                <i class="bi bi-grid-3x3-gap-fill"></i> All
                                <span class="filter-count"><?= $counts['total'] ?></span>
                            </a>
                            <a href="<?= site_url('admin/schools?status=pending') ?>" class="filter-item <?= $current_status == 'pending' ? 'active' : '' ?>">
                                <i class="bi bi-clock-history"></i> Pending
                                <span class="filter-count"><?= $counts['pending'] ?></span>
                            </a>
                            <a href="<?= site_url('admin/schools?status=approved') ?>" class="filter-item <?= $current_status == 'approved' ? 'active' : '' ?>">
                                <i class="bi bi-check-circle"></i> Approved
                                <span class="filter-count"><?= $counts['approved'] ?></span>
                            </a>
                            <a href="<?= site_url('admin/schools?status=suspended') ?>" class="filter-item <?= $current_status == 'suspended' ? 'active' : '' ?>">
                                <i class="bi bi-exclamation-circle"></i> Suspended
                                <span class="filter-count"><?= $counts['suspended'] ?></span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Search Bar -->
                    <div class="search-wrapper mb-4 px-5">
                        <form method="get" class="search-form">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control" 
                                    placeholder="Search by school name, principal, district..."
                                    value="<?= $search ?? '' ?>">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <?php if ($search): ?>
                                    <a href="<?= site_url('admin/schools') ?>" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-circle"></i> Clear
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Schools Table -->
                    <div class="table-responsive">
                        <table class="table schools-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Logo</th>
                                    <th>School Name</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Principal</th>
                                    <th>District</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                    <th style="width: 140px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($schools)): ?>
                                    <tr>
                                        <td colspan="10" class="text-center py-5">
                                            <i class="bi bi-building fs-1 text-muted"></i>
                                            <p class="mt-2 mb-0">No schools found</p>
                                            <a href="<?= site_url('admin/schools/create') ?>" class="btn btn-sm btn-primary mt-2">Register First School</a>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($schools as $school): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= $school->id ?></td>
                                            <td class="text-center">
                                                <?php if ($school->logo && file_exists(FCPATH . 'assets/uploads/schools/' . $school->logo)): ?>
                                                    <img src="<?= base_url('assets/uploads/schools/' . $school->logo) ?>" alt="Logo"
                                                        class="school-logo">
                                                <?php else: ?>
                                                    <div class="school-logo-placeholder">
                                                        <i class="bi bi-building"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong class="school-name"><?= esc($school->school_name) ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?= $school->school_type ?></span>
                                            </td>
                                            <td>
                                                <span class="category-badge"><?= esc($school->category ?? 'Others') ?></span>
                                            </td>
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
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="<?= site_url('admin/schools/view/' . $school->id) ?>" class="action-btn view" title="View">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin/schools/edit/' . $school->id) ?>" class="action-btn edit" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    
                                                    <?php if ($school->status == 'pending'): ?>
                                                        <a href="<?= site_url('admin/schools/approve/' . $school->id) ?>" class="action-btn approve" title="Approve"
                                                            onclick="return confirm('Approve this school? A school admin account will be created.')">
                                                            <i class="bi bi-check-lg"></i>
                                                        </a>
                                                        <a href="<?= site_url('admin/schools/reject-form/' . $school->id) ?>" class="action-btn reject" title="Reject">
                                                            <i class="bi bi-x-lg"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($school->status == 'approved'): ?>
                                                        <a href="<?= site_url('admin/schools/suspend-form/' . $school->id) ?>" class="action-btn suspend" title="Suspend">
                                                            <i class="bi bi-pause-circle"></i>
                                                        </a>
                                                        <a href="<?= site_url('admin/schools/resend-credentials/' . $school->id) ?>" class="action-btn email" title="Resend Credentials"
                                                            onclick="return confirm('Resend login credentials to this school?')">
                                                            <i class="bi bi-envelope"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($school->status == 'suspended'): ?>
                                                        <a href="<?= site_url('admin/schools/reinstate/' . $school->id) ?>" class="action-btn reinstate" title="Reinstate"
                                                            onclick="return confirm('Reinstate this school?')">
                                                            <i class="bi bi-arrow-repeat"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($school->status == 'rejected'): ?>
                                                        <a href="<?= site_url('admin/schools/edit/' . $school->id) ?>" class="action-btn edit" title="Edit & Reapply">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <button type="button" class="action-btn delete delete-btn"
                                                        data-id="<?= $school->id ?>"
                                                        data-name="<?= esc($school->school_name) ?>" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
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
                <p>Are you sure you want to delete <strong id="deleteSchoolName"></strong>?</p>
                <p class="text-danger">This action cannot be undone. All associated instructors and students will also be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<style>
/* Filters */
.filters-wrapper {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 0.5rem;
}

.filter-items {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.filter-item {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.2s ease;
    background: white;
    color: #6c757d;
    border: 1px solid #e9ecef;
}

.filter-item i {
    font-size: 0.9rem;
}

.filter-item:hover {
    background: #e9ecef;
    color: #495057;
}

.filter-item.active {
    background: #002868;
    color: white;
    border-color: #002868;
}

.filter-count {
    background: rgba(0,0,0,0.1);
    padding: 0.1rem 0.4rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}

.filter-item.active .filter-count {
    background: rgba(255,255,255,0.2);
}

/* Search */
.search-wrapper {
    margin-top: 1rem;
}

.input-group-text {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    color: #6c757d;
}

.form-control {
    border: 1px solid #e9ecef;
}

.form-control:focus {
    border-color: #002868;
    box-shadow: 0 0 0 3px rgba(0,40,104,0.1);
}

/* School Logo */
.school-logo {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 8px;
}

.school-logo-placeholder {
    width: 40px;
    height: 40px;
    background: #f8f9fa;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #adb5bd;
    font-size: 1.2rem;
}

.school-name {
    color: #002868;
}

/* Status Badges */
.status-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.category-badge {
    display: inline-block;
    padding: 0.25rem 0.65rem;
    border-radius: 50px;
    background: rgba(0, 40, 104, 0.08);
    color: #002868;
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

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.25rem;
    flex-wrap: wrap;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.2s ease;
    border: none;
    background: #f8f9fa;
    color: #6c757d;
    cursor: pointer;
}

.action-btn:hover {
    transform: translateY(-2px);
}

.action-btn.view:hover {
    background: #17a2b8;
    color: white;
}

.action-btn.edit:hover {
    background: #002868;
    color: white;
}

.action-btn.approve:hover {
    background: #28a745;
    color: white;
}

.action-btn.reject:hover {
    background: #dc3545;
    color: white;
}

.action-btn.suspend:hover {
    background: #ffc107;
    color: white;
}

.action-btn.email:hover {
    background: #fd7e14;
    color: white;
}

.action-btn.reinstate:hover {
    background: #20c997;
    color: white;
}

.action-btn.delete:hover {
    background: #BF0A30;
    color: white;
}

/* Table */
.schools-table th {
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.schools-table td {
    vertical-align: middle;
    font-size: 0.85rem;
}

/* Modal */
.modal-header.bg-danger {
    background: linear-gradient(135deg, #BF0A30 0%, #8B0000 100%);
}

/* Responsive */
@media (max-width: 768px) {
    .filter-items {
        justify-content: center;
    }
    
    .action-buttons {
        justify-content: center;
    }
    
    .schools-table {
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
            document.getElementById('deleteSchoolName').textContent = this.dataset.name;
            deleteModal.show();
        });
    });
    
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (deleteId) {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';
            
            fetch('<?= site_url('admin/schools/delete/') ?>' + deleteId, {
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
