<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Welcome Banner -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="welcome-banner">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>
                        <p class="mb-0">Welcome back, <?= session('username') ?>! Here's your system overview.</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-light text-dark p-2">
                            <i class="bi bi-calendar-check"></i> <?= date('l, d F Y') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="border-left-color: #002868;">
                <div class="stat-icon">
                    <i class="bi bi-building" style="color: #002868;"></i>
                </div>
                <div class="stat-number" id="totalSchools">0</div>
                <div class="stat-label">Total Schools</div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="border-left-color: #28a745;">
                <div class="stat-icon">
                    <i class="bi bi-people" style="color: #28a745;"></i>
                </div>
                <div class="stat-number" id="totalInstructors">0</div>
                <div class="stat-label">Total Instructors</div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="border-left-color: #17a2b8;">
                <div class="stat-icon">
                    <i class="bi bi-mortarboard" style="color: #17a2b8;"></i>
                </div>
                <div class="stat-number" id="totalStudents">0</div>
                <div class="stat-label">Total Students</div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="border-left-color: #ffc107;">
                <div class="stat-icon">
                    <i class="bi bi-check-circle" style="color: #ffc107;"></i>
                </div>
                <div class="stat-number" id="approvedSchools">0</div>
                <div class="stat-label">Approved Schools</div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions & Recent Activities -->
    <div class="row mt-4">
        <!-- Quick Actions Section -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card quick-actions-card">
                <div class="dashboard-card-header">
                    <div class="header-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h5 class="mb-0">Quick Actions</h5>
                    <span class="header-badge">4 Actions</span>
                </div>
                <div class="dashboard-card-body">
                    <div class="actions-grid">
                        <a href="<?= site_url('admin/schools/create') ?>" class="action-item">
                            <div class="action-icon primary">
                                <i class="bi bi-building-add"></i>
                            </div>
                            <div class="action-info">
                                <span class="action-title">Register School</span>
                                <span class="action-desc">Add new school to system</span>
                            </div>
                            <i class="bi bi-chevron-right action-arrow"></i>
                        </a>
                        <a href="<?= site_url('admin/academic-years/create') ?>" class="action-item">
                            <div class="action-icon success">
                                <i class="bi bi-calendar-plus"></i>
                            </div>
                            <div class="action-info">
                                <span class="action-title">Add Academic Year</span>
                                <span class="action-desc">Create new academic year</span>
                            </div>
                            <i class="bi bi-chevron-right action-arrow"></i>
                        </a>
                        <a href="<?= site_url('admin/schools?status=pending') ?>" class="action-item">
                            <div class="action-icon warning">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="action-info">
                                <span class="action-title">Pending Approvals</span>
                                <span class="action-desc">Review school registrations</span>
                            </div>
                            <i class="bi bi-chevron-right action-arrow"></i>
                        </a>
                        <a href="<?= site_url('admin/reports') ?>" class="action-item">
                            <div class="action-icon info">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <div class="action-info">
                                <span class="action-title">View Reports</span>
                                <span class="action-desc">Generate system reports</span>
                            </div>
                            <i class="bi bi-chevron-right action-arrow"></i>
                        </a>
                        <a href="<?= site_url('admin/messages/send') ?>" class="action-item">
                            <div class="action-icon danger">
                                <i class="bi bi-envelope-paper"></i>
                            </div>
                            <div class="action-info">
                                <span class="action-title">Broadcast Message</span>
                                <span class="action-desc">Send message to all schools</span>
                            </div>
                            <i class="bi bi-chevron-right action-arrow"></i>
                        </a>
                        <a href="<?= site_url('admin/blog/create') ?>" class="action-item">
                            <div class="action-icon secondary">
                                <i class="bi bi-newspaper"></i>
                            </div>
                            <div class="action-info">
                                <span class="action-title">Write Article</span>
                                <span class="action-desc">Publish news or announcement</span>
                            </div>
                            <i class="bi bi-chevron-right action-arrow"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activities Section -->
        <div class="col-lg-6 mb-4">
            <div class="dashboard-card recent-activities-card">
                <div class="dashboard-card-header">
                    <div class="header-icon">
                        <i class="bi bi-bell"></i>
                    </div>
                    <h5 class="mb-0">Recent Activities</h5>
                    <span class="header-badge">Real-time</span>
                </div>
                <div class="dashboard-card-body p-0">
                    <div id="recentActivities" class="activities-list">
                        <div class="text-center text-muted py-4">Loading activities...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Dashboard Card Styles */
.dashboard-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    height: 100%;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.dashboard-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.dashboard-card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1rem 1.5rem;
    border-bottom: 2px solid #BF0A30;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.dashboard-card-header .header-icon {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #002868 0%, #BF0A30 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.dashboard-card-header h5 {
    flex: 1;
    font-family: 'Playfair Display', serif;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
}

.dashboard-card-header .header-badge {
    background: #e9ecef;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.7rem;
    color: #6c757d;
}

.dashboard-card-body {
    padding: 1.25rem;
}

/* Quick Actions Grid */
.actions-grid {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.action-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.875rem 1rem;
    background: #f8f9fa;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.action-item:hover {
    background: white;
    border-color: #e9ecef;
    transform: translateX(4px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.action-item:hover .action-arrow {
    transform: translateX(4px);
    opacity: 1;
}

.action-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.action-icon.primary {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.action-icon.success {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.action-icon.warning {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.action-icon.info {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.action-icon.danger {
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
}

.action-icon.secondary {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.action-info {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.action-title {
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
}

.action-desc {
    font-size: 0.75rem;
    color: #6c757d;
    margin-top: 2px;
}

.action-arrow {
    color: #adb5bd;
    transition: all 0.2s ease;
    opacity: 0.5;
    font-size: 0.9rem;
}

/* Recent Activities List */
.activities-list {
    max-height: 380px;
    overflow-y: auto;
}

.activities-list::-webkit-scrollbar {
    width: 5px;
}

.activities-list::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.activities-list::-webkit-scrollbar-thumb {
    background: #BF0A30;
    border-radius: 5px;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #e9ecef;
    transition: background 0.2s ease;
}

.activity-item:hover {
    background: #f8f9fa;
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
}

.activity-icon.login {
    background: rgba(0, 40, 104, 0.1);
    color: #002868;
}

.activity-icon.logout {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.activity-icon.create {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.activity-icon.update {
    background: rgba(23, 162, 184, 0.1);
    color: #17a2b8;
}

.activity-icon.delete {
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
}

.activity-icon.upload {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.activity-icon.export {
    background: rgba(111, 66, 193, 0.1);
    color: #6f42c1;
}

.activity-icon.default {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.activity-content {
    flex: 1;
}

.activity-text {
    font-size: 0.85rem;
    color: #2c3e50;
    line-height: 1.4;
}

.activity-text strong {
    color: #002868;
}

.activity-time {
    font-size: 0.7rem;
    color: #adb5bd;
    margin-top: 4px;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.activity-time i {
    font-size: 0.7rem;
}

/* Welcome Banner */
.welcome-banner {
    background: linear-gradient(135deg, #002868 0%, #BF0A30 100%);
    border-radius: 16px;
    padding: 1.5rem;
    color: white;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Stat Cards */
.stat-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    text-align: center;
    border-left: 4px solid;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    font-family: 'Playfair Display', serif;
}

.stat-label {
    color: #6c757d;
    font-size: 0.9rem;
}
</style>

<script>
// Load dashboard statistics
fetch('<?= site_url('api/stats') ?>')
    .then(response => response.json())
    .then(data => {
        document.getElementById('totalSchools').textContent = data.schools || 0;
        document.getElementById('totalInstructors').textContent = data.instructors || 0;
        document.getElementById('totalStudents').textContent = data.students || 0;
        document.getElementById('approvedSchools').textContent = data.approved_schools || 0;
    })
    .catch(error => {
        console.error('Error loading stats:', error);
    });

// Load recent activities
fetch('<?= site_url('api/recent-activities') ?>')
    .then(response => response.json())
    .then(data => {
        const container = document.getElementById('recentActivities');
        if (data.length === 0) {
            container.innerHTML = '<div class="text-center text-muted py-4">No recent activities</div>';
            return;
        }
        
        let html = '<div class="activities-list">';
        data.forEach(activity => {
            html += `
                <div class="activity-item">
                    <div class="activity-icon ${getActivityIconClass(activity.action)}">
                        <i class="bi bi-${getActivityIcon(activity.action)}"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-text">
                            <strong>${escapeHtml(activity.username || 'System')}</strong> 
                            ${getActivityText(activity.action, activity.description)}
                        </div>
                        <div class="activity-time">
                            <i class="bi bi-clock"></i> ${formatDate(activity.created_at)}
                        </div>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        container.innerHTML = html;
    })
    .catch(error => {
        console.error('Error loading activities:', error);
        document.getElementById('recentActivities').innerHTML = '<div class="text-center text-muted py-4">Unable to load activities</div>';
    });

function getActivityIcon(action) {
    const icons = {
        'login': 'box-arrow-in-right',
        'logout': 'box-arrow-right',
        'create': 'plus-circle',
        'update': 'pencil',
        'delete': 'trash',
        'upload': 'cloud-upload',
        'export': 'download',
        'import': 'upload',
        'view': 'eye'
    };
    return icons[action] || 'info-circle';
}

function getActivityIconClass(action) {
    const classes = {
        'login': 'login',
        'logout': 'logout',
        'create': 'create',
        'update': 'update',
        'delete': 'delete',
        'upload': 'upload',
        'export': 'export'
    };
    return classes[action] || 'default';
}

function getActivityText(action, description) {
    if (description) return escapeHtml(description);
    
    const texts = {
        'login': 'logged into the system',
        'logout': 'logged out of the system',
        'create': 'created a new record',
        'update': 'updated a record',
        'delete': 'deleted a record',
        'upload': 'uploaded a file',
        'export': 'exported data'
    };
    return texts[action] || 'performed an action';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);
    
    if (diffMins < 1) return 'Just now';
    if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
    if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    if (diffDays < 7) return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
    
    return date.toLocaleDateString();
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<?= $this->endSection() ?>