<?= $this->extend('layouts/school') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="vintage-card mt-4">
                <div class="vintage-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h4 class="mb-0">
                        <i class="bi bi-mortarboard"></i> Students (Non-Promoted)
                    </h4>
                    <div class="action-buttons">
                        <a href="<?= site_url('school/students/import') ?>" class="btn btn-info btn-sm">
                            <i class="bi bi-upload"></i> Import CSV
                        </a>
                        <a href="<?= site_url('school/students/create') ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Add Student
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    
                    <!-- Filters -->
                    <div class="filter-section">
                        <form method="get" class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label">Academic Year</label>
                                <select name="academic_year" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Years</option>
                                    <?php foreach ($academic_years as $year): ?>
                                        <option value="<?= $year->id ?>" <?= ($current_academic_year ?? '') == $year->id ? 'selected' : '' ?>>
                                            <?= $year->year_name ?> <?= $year->is_active ? '(Active)' : '' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Remark</label>
                                <select name="remark" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Remarks</option>
                                    <?php foreach ($remarks as $remarkOption): ?>
                                        <option value="<?= $remarkOption ?>" <?= ($current_remark ?? '') == $remarkOption ? 'selected' : '' ?>>
                                            <?= $remarkOption ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Search</label>
                                <input type="text" name="search" class="form-control" placeholder="Search by name or class..." 
                                       value="<?= $search ?? '' ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search"></i> Search
                                </button>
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
                                <div class="stat-card-label">Total Students</div>
                            </div>
                        </div>
                        <div class="stat-card stat-failed">
                            <div class="stat-card-icon">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_remark']['Failed'] ?? 0) ?></div>
                                <div class="stat-card-label">Failed</div>
                            </div>
                        </div>
                        <div class="stat-card stat-expelled">
                            <div class="stat-card-icon">
                                <i class="bi bi-ban"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_remark']['Expelled'] ?? 0) ?></div>
                                <div class="stat-card-label">Expelled</div>
                            </div>
                        </div>
                        <div class="stat-card stat-dropped">
                            <div class="stat-card-icon">
                                <i class="bi bi-arrow-right-circle"></i>
                            </div>
                            <div class="stat-card-info">
                                <div class="stat-card-number"><?= number_format($stats['by_remark']['Dropped'] ?? 0) ?></div>
                                <div class="stat-card-label">Dropped</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Students Table -->
                    <div class="table-responsive">
                        <table class="students-table">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Student Name</th>
                                    <th>Class</th>
                                    <th>Remark</th>
                                    <th>Academic Year</th>
                                    <th>Added Date</th>
                                    <th style="width: 120px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="bi bi-mortarboard fs-1 text-muted"></i>
                                            <p class="mt-2 mb-0">No students found</p>
                                            <a href="<?= site_url('school/students/create') ?>" class="btn btn-sm btn-primary mt-2">Add Your First Student</a>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($students as $student): ?>
                                        <?php $isVerified = ($student->verification_status ?? 'pending') === 'verified'; ?>
                                        <tr class="remark-<?= strtolower($student->remark ?? 'not-promoted') ?>">
                                            <td class="text-center photo-cell" id="photo-cell-<?= $student->id ?>">
                                                <?php if ($student->thumbnail && file_exists(FCPATH . 'assets/uploads/thumbnails/' . $student->thumbnail)): ?>
                                                    <img src="<?= base_url('assets/uploads/thumbnails/' . $student->thumbnail) ?>" 
                                                         alt="Photo" class="student-photo"
                                                         onclick="showPhotoModal(<?= $student->id ?>, '<?= esc($student->student_name) ?>', '<?= base_url('assets/uploads/students/' . $student->photo) ?>')">
                                                <?php else: ?>
                                                    <div class="student-photo-placeholder" 
                                                         onclick="showPhotoModal(<?= $student->id ?>, '<?= esc($student->student_name) ?>', null)">
                                                        <i class="bi bi-person"></i>
                                                    </div>
                                                <?php endif; ?>
                                             </td>
                                            <td>
                                                <strong><?= esc($student->student_name) ?></strong>
                                                <?php if ($isVerified): ?>
                                                    <span class="verified-badge"><i class="bi bi-patch-check"></i> Verified</span>
                                                <?php endif; ?>
                                             </td>
                                            <td><?= esc($student->class) ?? '<span class="text-muted">—</span>' ?> </td>
                                            <td>
                                                <?php 
                                                    $badgeClass = 'secondary';
                                                    if ($student->remark == 'Failed') $badgeClass = 'danger';
                                                    elseif ($student->remark == 'Expelled') $badgeClass = 'dark';
                                                    elseif ($student->remark == 'Dropped') $badgeClass = 'warning';
                                                    elseif ($student->remark == 'Not Promoted') $badgeClass = 'info';
                                                ?>
                                                <span class="remark-badge remark-<?= $badgeClass ?>">
                                                    <?= $student->remark ?? 'Not Promoted' ?>
                                                </span>
                                             </td>
                                            <td>
                                                <?php
                                                    $year = array_filter($academic_years, function($y) use ($student) {
                                                        return $y->id == $student->academic_year_id;
                                                    });
                                                    $year = reset($year);
                                                    echo $year ? $year->year_name : '<span class="text-muted">—</span>';
                                                ?>
                                             </td>
                                            <td><?= date('d M Y', strtotime($student->created_at)) ?> </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <?php if ($isVerified): ?>
                                                        <button type="button" class="action-btn locked" title="Verified by DEO; locked" disabled>
                                                            <i class="bi bi-lock"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="action-btn photo" onclick="showPhotoModal(<?= $student->id ?>, '<?= esc($student->student_name) ?>', '<?= $student->photo ? base_url('assets/uploads/students/' . $student->photo) : '' ?>')" title="Upload/View Photo">
                                                            <i class="bi bi-camera"></i>
                                                        </button>
                                                        <a href="<?= site_url('school/students/edit/' . $student->id) ?>" class="action-btn edit" title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <button type="button" class="action-btn delete" onclick="confirmDelete(<?= $student->id ?>, '<?= esc($student->student_name) ?>')" title="Delete">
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

<!-- Photo Upload Modal -->
<div class="modal fade" id="photoModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="photoUploadForm" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="student_id" id="modal_student_id">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="photoModalTitle">Student Photo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div id="currentPhotoDisplay" class="mb-3"></div>
                    <div class="mb-3">
                        <label for="photo_file" class="form-label">Select New Photo</label>
                        <input type="file" class="form-control" id="photo_file" name="photo" accept="image/jpeg,image/png,image/jpg">
                        <div class="form-text">Max size: 5MB. Allowed: JPG, JPEG, PNG</div>
                    </div>
                    <div id="uploadMessage" class="alert d-none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger" id="deletePhotoBtn" style="display: none;">Delete Photo</button>
                    <button type="submit" class="btn btn-primary" id="uploadPhotoBtn">Upload Photo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteStudentName"></strong>?</p>
                <p class="text-danger">This action cannot be undone. All photos will also be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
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

.form-select, .form-control {
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 0.5rem 0.75rem;
    font-size: 0.85rem;
}

.form-select:focus, .form-control:focus {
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

/* Students Table */
.students-table {
    width: 100%;
    border-collapse: collapse;
}

.students-table th {
    background: #f8f9fa;
    padding: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #2c3e50;
    border-bottom: 2px solid #e9ecef;
}

.students-table td {
    padding: 0.75rem;
    font-size: 0.85rem;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.students-table tr:hover {
    background: #f8f9fa;
}

/* Row styling based on remark */
tr.remark-failed {
    border-left: 3px solid #dc3545;
}

tr.remark-expelled {
    border-left: 3px solid #343a40;
}

tr.remark-dropped {
    border-left: 3px solid #fd7e14;
}

/* Student Photo */
.student-photo {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 50%;
    cursor: pointer;
    border: 2px solid #e9ecef;
    transition: transform 0.2s ease;
}

.student-photo:hover {
    transform: scale(1.05);
    border-color: #002868;
}

.student-photo-placeholder {
    width: 45px;
    height: 45px;
    background: #f8f9fa;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: 2px solid #e9ecef;
    transition: all 0.2s ease;
}

.student-photo-placeholder:hover {
    border-color: #002868;
    background: #e9ecef;
}

.student-photo-placeholder i {
    font-size: 1.3rem;
    color: #adb5bd;
}

/* Remark Badge */
.remark-badge {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
}

.remark-danger {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.remark-dark {
    background: rgba(52, 58, 64, 0.1);
    color: #343a40;
}

.remark-warning {
    background: rgba(253, 126, 20, 0.1);
    color: #fd7e14;
}

.remark-info {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.remark-secondary {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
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

.action-btn.photo:hover {
    background: #28a745;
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

.action-btn.locked,
.action-btn.locked:hover {
    background: rgba(108, 117, 125, 0.14);
    color: #6c757d;
    cursor: not-allowed;
    transform: none;
}

/* Modal */
.modal-header.bg-primary {
    background: linear-gradient(135deg, #002868 0%, #BF0A30 100%);
}

.modal-header.bg-danger {
    background: linear-gradient(135deg, #BF0A30 0%, #8B0000 100%);
}

.modal-content {
    border-radius: 16px;
    overflow: hidden;
}

/* Form Text */
.form-text {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

/* Empty State */
.text-center.py-5 {
    background: #f8f9fa;
    border-radius: 12px;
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
    
    .students-table {
        min-width: 700px;
    }
}
</style>

<script>
    let deleteId = null;
    let modal = null;
    let deleteModal = null;
    
    document.addEventListener('DOMContentLoaded', function() {
        modal = new bootstrap.Modal(document.getElementById('photoModal'));
        deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    });
    
    function showPhotoModal(studentId, studentName, currentPhotoUrl) {
        document.getElementById('modal_student_id').value = studentId;
        document.getElementById('photoModalTitle').innerHTML = '<i class="bi bi-camera"></i> ' + studentName;
        
        const currentPhotoDiv = document.getElementById('currentPhotoDisplay');
        const deleteBtn = document.getElementById('deletePhotoBtn');
        const uploadMessage = document.getElementById('uploadMessage');
        
        uploadMessage.classList.add('d-none');
        document.getElementById('photo_file').value = '';
        
        if (currentPhotoUrl) {
            currentPhotoDiv.innerHTML = `
                <div class="border rounded p-2">
                    <img src="${currentPhotoUrl}" alt="Current Photo" style="max-height: 150px; max-width: 100%; border-radius: 10px;">
                    <p class="mt-2 mb-0 small text-muted">Current Photo</p>
                </div>
            `;
            deleteBtn.style.display = 'inline-block';
        } else {
            currentPhotoDiv.innerHTML = `
                <div class="border rounded p-3 text-muted">
                    <i class="bi bi-person-circle fs-1"></i>
                    <p class="mb-0">No photo uploaded yet</p>
                </div>
            `;
            deleteBtn.style.display = 'none';
        }
        
        modal.show();
    }
    
    document.getElementById('photoUploadForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const studentId = document.getElementById('modal_student_id').value;
        const fileInput = document.getElementById('photo_file');
        const uploadMessage = document.getElementById('uploadMessage');
        const uploadBtn = document.getElementById('uploadPhotoBtn');
        
        if (!fileInput.files.length) {
            uploadMessage.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Please select a photo to upload.';
            uploadMessage.classList.remove('d-none', 'alert-success', 'alert-danger');
            uploadMessage.classList.add('alert-warning');
            return;
        }
        
        const formData = new FormData();
        formData.append('photo', fileInput.files[0]);
        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        
        uploadBtn.disabled = true;
        uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Uploading...';
        
        fetch('<?= site_url('school/students/photo/') ?>' + studentId, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = 'Upload Photo';
            
            if (data.success) {
                uploadMessage.innerHTML = '<i class="bi bi-check-circle"></i> ' + data.message;
                uploadMessage.classList.remove('d-none', 'alert-warning', 'alert-danger');
                uploadMessage.classList.add('alert-success');
                setTimeout(() => { modal.hide(); location.reload(); }, 1000);
            } else {
                uploadMessage.innerHTML = '<i class="bi bi-exclamation-triangle"></i> ' + data.message;
                uploadMessage.classList.remove('d-none', 'alert-success');
                uploadMessage.classList.add('alert-danger');
            }
        })
        .catch(error => {
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = 'Upload Photo';
            uploadMessage.innerHTML = '<i class="bi bi-exclamation-triangle"></i> An error occurred.';
            uploadMessage.classList.remove('d-none', 'alert-success');
            uploadMessage.classList.add('alert-danger');
        });
    });
    
    document.getElementById('deletePhotoBtn').addEventListener('click', function() {
        const studentId = document.getElementById('modal_student_id').value;
        if (confirm('Delete this student\'s photo?')) {
            fetch('<?= site_url('school/students/delete-photo/') ?>' + studentId, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) { modal.hide(); location.reload(); }
                else { alert(data.message); }
            });
        }
    });
    
    function confirmDelete(id, name) {
        deleteId = id;
        document.getElementById('deleteStudentName').textContent = name;
        deleteModal.show();
    }
    
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (deleteId) {
            fetch('<?= site_url('school/students/delete/') ?>' + deleteId, {
                method: 'DELETE',
                headers: { 'X-Requested-With': 'XMLHttpRequest', '<?= csrf_header() ?>': '<?= csrf_hash() ?>' }
            })
            .then(response => response.json())
            .then(data => { if (data.success) location.reload(); else alert(data.message); });
        }
    });
</script>

<?= $this->endSection() ?>
