<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-people"></i> User Management
                    </h4>
                    <a href="<?= site_url('admin/users/create') ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Add User
                    </a>
                </div>
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table class="table users-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Roles</th>
                                    <th>School</th>
                                    <th>Status</th>
                                    <th>Last Login</th>
                                    <th style="width: 120px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($users)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-people fs-1 text-muted"></i>
                                            <p class="mt-2 mb-0">No users found</p>
                                            <a href="<?= site_url('admin/users/create') ?>" class="btn btn-sm btn-primary mt-2">Add First User</a>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($users as $user): ?>
                                        <tr class="<?= !$user->is_active ? 'table-inactive' : '' ?>">
                                            <td class="fw-semibold"><?= $user->id ?></td>
                                            <td>
                                                <div class="user-info">
                                                    <div class="user-avatar">
                                                        <i class="bi bi-person-circle"></i>
                                                    </div>
                                                    <div class="user-details">
                                                        <strong><?= esc($user->username) ?></strong>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= esc($user->email) ?></td>
                                            <td>
                                                <?php foreach ($user->roles as $role): ?>
                                                    <span class="role-badge role-<?= $role->role_name ?>">
                                                        <?= ucfirst($role->role_name) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </td>
                                            <td><?= esc($user->school_name) ?: '<span class="text-muted">—</span>' ?></td>
                                            <td>
                                                <?php if ($user->is_active): ?>
                                                    <span class="status-badge status-active">
                                                        <i class="bi bi-check-circle"></i> Active
                                                    </span>
                                                <?php else: ?>
                                                    <span class="status-badge status-inactive">
                                                        <i class="bi bi-x-circle"></i> Inactive
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $user->last_login ? date('d M Y', strtotime($user->last_login)) : '<span class="text-muted">Never</span>' ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="<?= site_url('admin/users/edit/' . $user->id) ?>" class="action-btn edit" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <?php if ($user->id != session('user_id')): ?>
                                                        <button type="button" class="action-btn <?= $user->is_active ? 'suspend' : 'approve' ?> toggle-status-btn" 
                                                                data-id="<?= $user->id ?>" 
                                                                data-status="<?= $user->is_active ?>"
                                                                title="<?= $user->is_active ? 'Deactivate' : 'Activate' ?>">
                                                            <i class="bi bi-<?= $user->is_active ? 'pause-circle' : 'play-circle' ?>"></i>
                                                        </button>
                                                        <button type="button" class="action-btn delete delete-btn" 
                                                                data-id="<?= $user->id ?>" 
                                                                data-name="<?= esc($user->username) ?>"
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
                <p>Are you sure you want to delete <strong id="deleteUserName"></strong>?</p>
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
/* Users Table */
.users-table th {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: #f8f9fa;
    border-bottom: 2px solid #e9ecef;
}

.users-table td {
    vertical-align: middle;
    font-size: 0.85rem;
    padding: 0.75rem;
}

.table-inactive {
    background: #fff8f0;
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
    background: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 1.2rem;
}

.user-details strong {
    color: #2c3e50;
}

/* Role Badges */
.role-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    margin-right: 0.25rem;
}

.role-super_admin {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.role-school_admin {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.role-public {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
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
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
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

.action-btn.approve:hover {
    background: #28a745;
    color: white;
}

.action-btn.suspend:hover {
    background: #ffc107;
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
    .users-table {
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
            document.getElementById('deleteUserName').textContent = this.dataset.name;
            deleteModal.show();
        });
    });
    
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (deleteId) {
            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Deleting...';
            
            fetch('<?= site_url('admin/users/delete/') ?>' + deleteId, {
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
    
    document.querySelectorAll('.toggle-status-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const currentStatus = this.dataset.status;
            const action = currentStatus == '1' ? 'deactivate' : 'activate';
            
            if (confirm(`Are you sure you want to ${action} this user?`)) {
                const btn = this;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
                
                fetch('<?= site_url('admin/users/toggle-status/') ?>' + id, {
                    method: 'POST',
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
                        btn.innerHTML = `<i class="bi bi-${currentStatus == '1' ? 'pause-circle' : 'play-circle'}"></i>`;
                    }
                })
                .catch(error => {
                    alert('An error occurred.');
                    btn.disabled = false;
                    btn.innerHTML = `<i class="bi bi-${currentStatus == '1' ? 'pause-circle' : 'play-circle'}"></i>`;
                });
            }
        });
    });
</script>

<?= $this->endSection() ?>