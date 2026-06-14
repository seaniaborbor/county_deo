<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> | <?= SYSTEM_SHORT_NAME ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F4E9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #002868 0%, #001a4d 100%);
            border-bottom: 3px solid #BF0A30;
            z-index: 1001;
        }
        
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }
        
        /* Sidebar Toggle Button */
        .sidebar-toggle {
            background: transparent;
            border: none;
            color: white;
            font-size: 1.2rem;
            margin-right: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .sidebar-toggle:hover {
            color: #BF0A30;
        }
        
        /* Wrapper for sidebar + content */
        .wrapper {
            display: flex;
            flex: 1;
            min-height: calc(100vh - 56px);
        }
        
        /* Sidebar - Full height */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            flex-shrink: 0;
            overflow-y: auto;
            height: calc(100vh - 56px);
            position: sticky;
            top: 56px;
            transition: width 0.3s ease;
            z-index: 1000;
        }
        
        .sidebar.collapsed {
            width: 70px;
        }
        
        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed .nav-section-title,
        .sidebar.collapsed .group-arrow,
        .sidebar.collapsed .group-header span {
            display: none;
        }
        
        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 0.75rem;
        }
        
        .sidebar.collapsed .nav-link i {
            margin: 0;
            font-size: 1.3rem;
        }
        
        .sidebar.collapsed .group-content {
            display: none !important;
        }
        
        .sidebar.collapsed .group-header {
            justify-content: center;
            padding: 0.75rem;
        }
        
        .sidebar.collapsed .group-header .group-title i {
            margin: 0;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: #2c3e50;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: #BF0A30;
            border-radius: 5px;
        }
        
        .sidebar .nav-section {
            padding: 0.5rem 0;
        }
        
        .sidebar .nav-section-title {
            padding: 0.75rem 1rem 0.5rem;
            color: rgba(255,255,255,0.5);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            transition: opacity 0.3s ease;
        }
        
        /* Group Header */
        .group-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            padding: 0.75rem 1rem;
            color: #ecf0f1;
            transition: all 0.3s ease;
        }
        
        .group-header:hover {
            background-color: #34495e;
        }
        
        .group-header .group-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
        }
        
        .group-header .group-title i {
            width: 24px;
            font-size: 1.1rem;
        }
        
        .group-arrow {
            transition: transform 0.3s ease;
            font-size: 0.8rem;
        }
        
        .group-header.active .group-arrow {
            transform: rotate(90deg);
        }
        
        .group-content {
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .group-content.collapsed {
            max-height: 0 !important;
        }
        
        .group-content .nav-link {
            padding-left: 2.5rem;
        }
        
        /* Regular Nav Link (non-group) */
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .sidebar .nav-link:hover {
            background-color: #34495e;
            color: white;
        }
        
        .sidebar .nav-link.active {
            background-color: #BF0A30;
            color: white;
        }
        
        .sidebar .nav-link i {
            width: 24px;
            font-size: 1.1rem;
        }
        
        /* Main Content Area */
        .main-content {
            flex: 1;
            padding: 1.5rem;
            overflow-x: auto;
            transition: margin 0.3s ease;
        }
        
        /* Cards */
        .vintage-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            background: white;
        }
        
        .vintage-card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%;
            border-bottom: 2px solid #BF0A30;
            border-radius: 12px 12px 0 0;
            padding: 1rem 1.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #002868 0%, #BF0A30 100%);
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,40,104,0.3);
        }
        
        .table {
            font-family: 'Inter', sans-serif;
        }
        
        .table thead th {
            background-color: #002868;
            color: white;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: static;
                height: auto;
            }
            .wrapper {
                flex-direction: column;
            }
            .sidebar.collapsed {
                width: 100%;
            }
            .sidebar.collapsed .nav-link span,
            .sidebar.collapsed .nav-section-title,
            .sidebar.collapsed .group-arrow,
            .sidebar.collapsed .group-header span {
                display: inline;
            }
            .sidebar.collapsed .nav-link {
                justify-content: flex-start;
            }
            .sidebar.collapsed .group-header {
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark sticky-top">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <a class="navbar-brand" href="<?= site_url('school/dashboard') ?>">
                    <i class="bi bi-building"></i> <?= SYSTEM_SHORT_NAME ?> - School Portal
                </a>
            </div>
            <div class="dropdown">
                <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> <?= session('username') ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= site_url('school/profile') ?>"><i class="bi bi-building"></i> School Profile</a></li>
                    <li><a class="dropdown-item" href="<?= site_url('school/change-password') ?>"><i class="bi bi-key"></i> Change Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Wrapper for Sidebar + Content -->
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <!-- Dashboard (No group, always visible) -->
            <div class="nav-section">
                <div class="nav-section-title">MAIN</div>
                <a href="<?= site_url('school/dashboard') ?>" class="nav-link <?= service('uri')->getSegment(2) == 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
                </a>
            </div>
            
            <!-- School Profile Group -->
            <div class="nav-section">
                <div class="nav-section-title">SCHOOL INFO</div>
                <div class="group-header" data-group="profile">
                    <div class="group-title">
                        <i class="bi bi-building"></i> <span>School Profile</span>
                    </div>
                    <i class="bi bi-chevron-right group-arrow"></i>
                </div>
                <div class="group-content" id="group-profile">
                    <a href="<?= site_url('school/profile') ?>" class="nav-link <?= service('uri')->getSegment(2) == 'profile' ? 'active' : '' ?>">
                        <i class="bi bi-building"></i> <span>School Profile</span>
                    </a>
                    <a href="<?= site_url('school/change-password') ?>" class="nav-link <?= service('uri')->getSegment(2) == 'change-password' ? 'active' : '' ?>">
                        <i class="bi bi-key"></i> <span>Change Password</span>
                    </a>
                </div>
            </div>
            
            <!-- Instructor Management Group -->
            <div class="nav-section">
                <div class="nav-section-title">INSTRUCTORS</div>
                <div class="group-header" data-group="instructors">
                    <div class="group-title">
                        <i class="bi bi-people"></i> <span>Instructors</span>
                    </div>
                    <i class="bi bi-chevron-right group-arrow"></i>
                </div>
                <div class="group-content" id="group-instructors">
                    <a href="<?= site_url('school/instructors') ?>" class="nav-link <?= service('uri')->getSegment(2) == 'instructors' && !strpos(current_url(), 'create') && !strpos(current_url(), 'import') ? 'active' : '' ?>">
                        <i class="bi bi-people"></i> <span>All Instructors</span>
                    </a>
                    <a href="<?= site_url('school/instructors/create') ?>" class="nav-link <?= strpos(current_url(), 'create') !== false ? 'active' : '' ?>">
                        <i class="bi bi-person-plus"></i> <span>Add Instructor</span>
                    </a>
                    <a href="<?= site_url('school/instructors/import') ?>" class="nav-link <?= strpos(current_url(), 'import') !== false ? 'active' : '' ?>">
                        <i class="bi bi-upload"></i> <span>Import CSV</span>
                    </a>
                </div>
            </div>
            
            <!-- Student Management Group -->
            <div class="nav-section">
                <div class="nav-section-title">STUDENTS</div>
                <div class="group-header" data-group="students">
                    <div class="group-title">
                        <i class="bi bi-mortarboard"></i> <span>Students</span>
                    </div>
                    <i class="bi bi-chevron-right group-arrow"></i>
                </div>
                <div class="group-content" id="group-students">
                    <a href="<?= site_url('school/students') ?>" class="nav-link <?= service('uri')->getSegment(2) == 'students' && !strpos(current_url(), 'create') && !strpos(current_url(), 'import') ? 'active' : '' ?>">
                        <i class="bi bi-mortarboard"></i> <span>All Students</span>
                    </a>
                    <a href="<?= site_url('school/students/create') ?>" class="nav-link <?= strpos(current_url(), 'create') !== false ? 'active' : '' ?>">
                        <i class="bi bi-person-plus"></i> <span>Add Student</span>
                    </a>
                    <a href="<?= site_url('school/students/import') ?>" class="nav-link <?= strpos(current_url(), 'import') !== false ? 'active' : '' ?>">
                        <i class="bi bi-upload"></i> <span>Import CSV</span>
                    </a>
                </div>
            </div>
            
            <!-- Annual Submissions Group -->
            <div class="nav-section">
                <div class="nav-section-title">ANNUAL SUBMISSIONS</div>
                <div class="group-header" data-group="submissions">
                    <div class="group-title">
                        <i class="bi bi-file-text"></i> <span>Submissions</span>
                    </div>
                    <i class="bi bi-chevron-right group-arrow"></i>
                </div>
                <div class="group-content" id="group-submissions">
                    <a href="<?= site_url('school/statistics/permit') ?>" class="nav-link <?= strpos(current_url(), 'permit') !== false ? 'active' : '' ?>">
                        <i class="bi bi-file-pdf"></i> <span>Registration Permit</span>
                    </a>
                    <a href="<?= site_url('school/statistics/statistics') ?>" class="nav-link <?= strpos(current_url(), 'statistics') !== false ? 'active' : '' ?>">
                        <i class="bi bi-graph-up"></i> <span>Annual Statistics</span>
                    </a>
                </div>
            </div>
            
            <!-- Communication Group -->
            <div class="nav-section">
                <div class="nav-section-title">COMMUNICATION</div>
                <div class="group-header" data-group="messages">
                    <div class="group-title">
                        <i class="bi bi-envelope"></i> <span>Messages</span>
                    </div>
                    <i class="bi bi-chevron-right group-arrow"></i>
                </div>
                <div class="group-content" id="group-messages">
                    <a href="<?= site_url('school/messages') ?>" class="nav-link <?= service('uri')->getSegment(2) == 'messages' && !strpos(current_url(), 'sent') && !strpos(current_url(), 'send') ? 'active' : '' ?>">
                        <i class="bi bi-inbox"></i> <span>Inbox</span>
                    </a>
                    <a href="<?= site_url('school/messages/sent') ?>" class="nav-link <?= strpos(current_url(), 'sent') !== false ? 'active' : '' ?>">
                        <i class="bi bi-send"></i> <span>Sent Messages</span>
                    </a>
                    <a href="<?= site_url('school/messages/send') ?>" class="nav-link <?= strpos(current_url(), 'send') !== false ? 'active' : '' ?>">
                        <i class="bi bi-plus-circle"></i> <span>Compose</span>
                    </a>
                </div>
            </div>
            
            <!-- Reports Group -->
            <div class="nav-section">
                <div class="nav-section-title">REPORTS</div>
                <div class="group-header" data-group="reports">
                    <div class="group-title">
                        <i class="bi bi-graph-up"></i> <span>Reports</span>
                    </div>
                    <i class="bi bi-chevron-right group-arrow"></i>
                </div>
                <div class="group-content" id="group-reports">
                    <a href="<?= site_url('school/reports') ?>" class="nav-link <?= service('uri')->getSegment(2) == 'reports' && !strpos(current_url(), 'instructors') && !strpos(current_url(), 'students') && !strpos(current_url(), 'summary') ? 'active' : '' ?>">
                        <i class="bi bi-graph-up"></i> <span>Reports Center</span>
                    </a>
                    <a href="<?= site_url('school/reports/instructors') ?>" class="nav-link <?= strpos(current_url(), 'instructors') !== false ? 'active' : '' ?>">
                        <i class="bi bi-people"></i> <span>Instructors Report</span>
                    </a>
                    <a href="<?= site_url('school/reports/students') ?>" class="nav-link <?= strpos(current_url(), 'students') !== false ? 'active' : '' ?>">
                        <i class="bi bi-mortarboard"></i> <span>Students Report</span>
                    </a>
                    <a href="<?= site_url('school/reports/summary') ?>" class="nav-link <?= strpos(current_url(), 'summary') !== false ? 'active' : '' ?>">
                        <i class="bi bi-file-text"></i> <span>School Summary</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <?= view('partials/_alerts') ?>
            <?= $this->renderSection('content') ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Collapse Toggle
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        
        // Load saved state
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }
        
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });
        
        // Collapsible Groups
        const currentUrl = window.location.href;
        const groups = ['profile', 'instructors', 'students', 'submissions', 'messages', 'reports'];
        const groupElements = {};
        
        groups.forEach(group => {
            const header = document.querySelector(`.group-header[data-group="${group}"]`);
            const content = document.getElementById(`group-${group}`);
            if (header && content) {
                groupElements[group] = { header, content };
                
                // Check if any link in this group is active
                const links = content.querySelectorAll('.nav-link');
                let hasActive = false;
                links.forEach(link => {
                    if (link.classList.contains('active')) {
                        hasActive = true;
                    }
                });
                
                // Set initial state - all closed except active group
                if (hasActive) {
                    header.classList.add('active');
                    content.style.maxHeight = content.scrollHeight + 'px';
                } else {
                    header.classList.remove('active');
                    content.style.maxHeight = '0';
                }
                
                // Add click handler
                header.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isActive = header.classList.contains('active');
                    
                    // Close all groups
                    groups.forEach(g => {
                        const h = groupElements[g]?.header;
                        const c = groupElements[g]?.content;
                        if (h && c) {
                            h.classList.remove('active');
                            c.style.maxHeight = '0';
                        }
                    });
                    
                    // Open clicked group if it wasn't active
                    if (!isActive) {
                        header.classList.add('active');
                        content.style.maxHeight = content.scrollHeight + 'px';
                    }
                });
            }
        });
        
        // Handle window resize to adjust max-height
        window.addEventListener('resize', () => {
            groups.forEach(group => {
                const header = groupElements[group]?.header;
                const content = groupElements[group]?.content;
                if (header && content && header.classList.contains('active')) {
                    content.style.maxHeight = content.scrollHeight + 'px';
                }
            });
        });
    </script>
</body>
</html>