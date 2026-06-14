<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login' ?> | <?= SYSTEM_NAME ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --liberia-blue: #002868;
            --liberia-red: #BF0A30;
            --liberia-white: #FFFFFF;
            --gray-50: #F8F9FA;
            --gray-100: #F1F3F5;
            --gray-200: #E9ECEF;
            --gray-600: #6C757D;
            --gray-800: #343A40;
            --red-light: #fce4e4;
            --red-dark: #8B0000;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Navbar */
        .navbar {
            background: var(--liberia-white);
            border-bottom: 2px solid var(--liberia-red);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--liberia-blue) !important;
        }
        
        .navbar-brand i {
            color: var(--liberia-red);
        }
        
        .navbar-nav .nav-link {
            color: var(--gray-600) !important;
            font-weight: 500;
            transition: color 0.2s ease;
            padding: 0.5rem 1rem;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--liberia-blue) !important;
        }
        
        .navbar-nav .nav-link.active {
            color: var(--liberia-blue) !important;
            font-weight: 600;
        }
        
        /* Auth Container */
        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        /* Auth Card */
        .auth-card {
            max-width: 450px;
            width: 100%;
            background: var(--liberia-white);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid var(--gray-200);
        }
        
        .auth-card-header {
            background: var(--liberia-white);
            border-bottom: 2px solid var(--liberia-red);
            padding: 1.5rem;
            text-align: center;
        }
        
        .auth-card-header h4 {
            color: var(--liberia-blue);
            margin: 0;
            font-family: 'Playfair Display', serif;
        }
        
        .auth-card-header i {
            color: var(--liberia-red);
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .auth-card-body {
            padding: 2rem;
        }
        
        /* Forms */
        .form-floating > .form-control,
        .form-floating > .form-select {
            background: var(--liberia-white);
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
        }
        
        .form-floating > .form-control:focus,
        .form-floating > .form-select:focus {
            border-color: var(--liberia-blue);
            box-shadow: 0 0 0 3px rgba(0, 40, 104, 0.1);
        }
        
        .form-floating > label {
            font-family: 'Inter', sans-serif;
            color: var(--gray-600);
        }
        
        /* Buttons */
        .btn-auth {
            background: var(--liberia-blue);
            border: none;
            border-radius: 8px;
            padding: 0.875rem;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: all 0.2s ease;
        }
        
        .btn-auth:hover {
            background: #001a4d;
            transform: translateY(-1px);
        }
        
        .btn-outline-auth {
            border: 1.5px solid var(--liberia-red);
            color: var(--liberia-red);
            background: transparent;
            border-radius: 8px;
            padding: 0.875rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.2s ease;
        }
        
        .btn-outline-auth:hover {
            background: var(--liberia-red);
            color: white;
            transform: translateY(-1px);
        }
        
        .auth-link {
            color: var(--liberia-blue);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        
        .auth-link:hover {
            color: var(--liberia-red);
            text-decoration: underline;
        }
        
        /* Alerts */
        .alert {
            border-radius: 8px;
            border: none;
            border-left: 4px solid;
        }
        
        .alert-success {
            background-color: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        
        .alert-danger {
            background-color: var(--red-light);
            border-left-color: var(--liberia-red);
            color: var(--red-dark);
        }
        
        .alert-warning {
            background-color: #fff3cd;
            border-left-color: #ffc107;
            color: #856404;
        }
        
        .alert-info {
            background-color: #d1ecf1;
            border-left-color: #17a2b8;
            color: #0c5460;
        }
        
        .remember-checkbox {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
        }
        
        .remember-checkbox input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--liberia-blue);
        }
        
        .remember-checkbox label {
            color: var(--gray-600);
            margin: 0;
        }
        
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
            color: var(--gray-600);
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .divider span {
            padding: 0 1rem;
            font-size: 0.875rem;
        }
        
        /* Footer */
        .footer {
            background: var(--liberia-white);
            border-top: 2px solid var(--liberia-red);
            padding: 2rem 0;
            margin-top: auto;
        }
        
        .footer .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .footer p {
            margin: 0;
            color: var(--gray-600);
            font-size: 0.8rem;
            text-align: center;
        }
        
        .footer a {
            color: var(--gray-600);
            text-decoration: none;
        }
        
        .footer a:hover {
            color: var(--liberia-blue);
        }
        
        @media (max-width: 576px) {
            .auth-container {
                padding: 1rem;
            }
            
            .auth-card-body {
                padding: 1.5rem;
            }
            
            .auth-card-header {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url('/') ?>">
                <i class="bi bi-building"></i> <?= SYSTEM_SHORT_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('/') ?>">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('blog') ?>">
                            <i class="bi bi-newspaper"></i> News
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('verification') ?>">
                            <i class="bi bi-shield-check"></i> Verification
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('about') ?>">
                            <i class="bi bi-info-circle"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('contact') ?>">
                            <i class="bi bi-envelope"></i> Contact
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Auth Content -->
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-card-header">
                <i class="bi bi-shield-check"></i>
                <h4><?= $title ?? 'Authentication' ?></h4>
            </div>
            <div class="auth-card-body">
                <?= view('partials/_alerts') ?>
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> District Education Office - Liberia. All rights reserved.</p>
            <p class="mt-1">
                <a href="<?= site_url('terms') ?>">Terms</a> | 
                <a href="<?= site_url('privacy') ?>">Privacy</a> | 
                <a href="<?= site_url('contact') ?>">Contact</a>
            </p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>