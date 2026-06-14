<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Welcome' ?> | <?= SYSTEM_NAME ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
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
            line-height: 1.6;
        }
        
        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }
        
        /* Navbar - Clean White with subtle bottom border */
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
        
        /* Hero Section - Clean */
        .hero-section {
            background: linear-gradient(135deg, var(--liberia-white) 0%, var(--gray-50) 100%);
            padding: 4rem 0;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .hero-section h1 {
            font-size: 3rem;
            color: var(--liberia-blue);
            margin-bottom: 1.5rem;
        }
        
        .hero-section h1 span {
            color: var(--liberia-red);
        }
        
        .hero-section .lead {
            font-size: 1.25rem;
            color: var(--gray-600);
            margin-bottom: 2rem;
        }
        
        /* Buttons with Red Accents */
        .btn-primary {
            background: var(--liberia-blue);
            border: none;
            padding: 0.75rem 1.75rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .btn-primary:hover {
            background: #001a4d;
            transform: translateY(-1px);
        }
        
        .btn-outline-primary {
            border: 1.5px solid var(--liberia-blue);
            color: var(--liberia-blue);
            background: transparent;
            padding: 0.75rem 1.75rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--liberia-blue);
            color: white;
            transform: translateY(-1px);
        }
        
        .btn-outline-danger {
            border: 1.5px solid var(--liberia-red);
            color: var(--liberia-red);
            background: transparent;
            padding: 0.75rem 1.75rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .btn-outline-danger:hover {
            background: var(--liberia-red);
            color: white;
            transform: translateY(-1px);
        }
        
        .btn-danger {
            background: var(--liberia-red);
            border: none;
            padding: 0.75rem 1.75rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .btn-danger:hover {
            background: #8B0000;
            transform: translateY(-1px);
        }
        
        /* Cards */
        .feature-card {
            background: var(--liberia-white);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid var(--gray-200);
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-color: var(--gray-300);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .feature-icon i:first-child {
            color: var(--liberia-blue);
        }
        
        .feature-icon i:last-child {
            color: var(--liberia-red);
            font-size: 1rem;
            position: relative;
            top: -10px;
        }
        
        .feature-card h4 {
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
            color: var(--gray-800);
        }
        
        .feature-card p {
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        
        /* Blog Cards */
        .blog-card {
            background: var(--liberia-white);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid var(--gray-200);
            height: 100%;
        }
        
        .blog-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        
        .blog-image {
            height: 200px;
            overflow: hidden;
            background: var(--gray-100);
        }
        
        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .blog-card:hover .blog-image img {
            transform: scale(1.03);
        }
        
        .blog-content {
            padding: 1.5rem;
        }
        
        .blog-meta {
            font-size: 0.8rem;
            color: var(--liberia-red);
            margin-bottom: 0.75rem;
        }
        
        .blog-meta i {
            margin-right: 0.25rem;
        }
        
        .blog-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--gray-800);
            text-decoration: none;
        }
        
        .blog-title a {
            color: inherit;
            text-decoration: none;
        }
        
        .blog-title a:hover {
            color: var(--liberia-blue);
        }
        
        .blog-excerpt {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        /* Stats Section */
        .stats-section {
            background: var(--gray-100);
            padding: 3rem 0;
            margin: 3rem 0;
        }
        
        .stat-card {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--liberia-blue);
            font-family: 'Playfair Display', serif;
        }
        
        .stat-label {
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        
        .stat-red {
            color: var(--liberia-red);
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--liberia-blue) 0%, #001a4d 100%);
            padding: 3rem;
            border-radius: 16px;
            text-align: center;
            margin: 2rem 0;
            color: white;
        }
        
        .cta-section .btn-light {
            background: var(--liberia-white);
            color: var(--liberia-blue);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 8px;
        }
        
        .cta-section .btn-light:hover {
            background: var(--gray-100);
            transform: translateY(-1px);
        }
        
        /* Footer */
        .footer {
            background: var(--liberia-white);
            border-top: 2px solid var(--liberia-red);
            padding: 3rem 0 2rem;
            margin-top: 3rem;
        }
        
        .footer h5 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--gray-800);
        }
        
        .footer h5 i {
            color: var(--liberia-red);
            margin-right: 0.5rem;
        }
        
        .footer a {
            color: var(--gray-600);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.2s ease;
        }
        
        .footer a:hover {
            color: var(--liberia-blue);
        }
        
        .footer ul {
            padding-left: 0;
        }
        
        .footer li {
            list-style: none;
            margin-bottom: 0.5rem;
        }
        
        .social-links a {
            font-size: 1.25rem;
            margin-right: 1rem;
            color: var(--gray-600);
        }
        
        .social-links a:hover {
            color: var(--liberia-blue);
        }
        
        .seal {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-200);
            font-size: 0.75rem;
            color: var(--gray-600);
        }
        
        .seal i {
            color: var(--liberia-red);
        }
        
        /* Section Headers */
        .section-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .section-header h2 {
            font-size: 2rem;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
        }
        
        .section-header h2 i {
            color: var(--liberia-red);
            margin-right: 0.5rem;
        }
        
        .section-header p {
            color: var(--gray-600);
            font-size: 1rem;
        }
        
        /* Auth Card Styling */
        .auth-card {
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
        
        /* Alert Styles */
        .alert-danger {
            background-color: var(--red-light);
            border-left: 4px solid var(--liberia-red);
            color: var(--red-dark);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding: 2rem 0;
                text-align: center;
            }
            
            .hero-section h1 {
                font-size: 2rem;
            }
            
            .section-header h2 {
                font-size: 1.5rem;
            }
            
            .navbar-brand {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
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
                        <a class="nav-link <?= current_url() == site_url('/') ? 'active' : '' ?>" href="<?= site_url('/') ?>">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'blog') !== false ? 'active' : '' ?>" href="<?= site_url('blog') ?>">
                            <i class="bi bi-newspaper"></i> News
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'verification') !== false ? 'active' : '' ?>" href="<?= site_url('verification') ?>">
                            <i class="bi bi-shield-check"></i> Verification
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'about') !== false ? 'active' : '' ?>" href="<?= site_url('about') ?>">
                            <i class="bi bi-info-circle"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'contact') !== false ? 'active' : '' ?>" href="<?= site_url('contact') ?>">
                            <i class="bi bi-envelope"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(current_url(), 'login') !== false || strpos(current_url(), 'forgot') !== false || strpos(current_url(), 'reset') !== false ? 'active' : '' ?>" href="<?= site_url('login') ?>">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main>
        <?= view('partials/_alerts') ?>
        <?= $this->renderSection('content') ?>
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="bi bi-building"></i> <?= SYSTEM_SHORT_NAME ?></h5>
                    <p class="small text-muted">District Education Office - Liberia<br>School Management & Public Verification System</p>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="<?= site_url('/') ?>">Home</a></li>
                        <li><a href="<?= site_url('blog') ?>">News</a></li>
                        <li><a href="<?= site_url('verification') ?>">Verification</a></li>
                        <li><a href="<?= site_url('about') ?>">About</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Legal</h5>
                    <ul>
                        <li><a href="<?= site_url('terms') ?>">Terms of Use</a></li>
                        <li><a href="<?= site_url('privacy') ?>">Privacy Policy</a></li>
                        <li><a href="<?= site_url('accessibility') ?>">Accessibility</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Contact</h5>
                    <ul>
                        <li><i class="bi bi-geo-alt me-2"></i> Monrovia, Liberia</li>
                        <li><i class="bi bi-envelope me-2"></i> info@deo.gov.lr</li>
                        <li><i class="bi bi-telephone me-2"></i> +231-XXX-XXXX</li>
                    </ul>
                </div>
            </div>
            <div class="seal">
                <i class="bi bi-shield-check"></i> Official Government Portal
                <br>
                <small>&copy; <?= date('Y') ?> District Education Office - Liberia. All rights reserved.</small>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>