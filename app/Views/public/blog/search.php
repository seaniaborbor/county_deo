<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="hero-badge">
                    <i class="bi bi-search"></i> Search Results
                </div>
                <h1>Search: <?= esc($keyword) ?></h1>
                <p class="lead">Found <?= $total ?> article(s) matching your search</p>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <?php if (empty($posts)): ?>
                <div class="empty-state">
                    <i class="bi bi-search fs-1 text-muted"></i>
                    <h4>No Results Found</h4>
                    <p>No articles match your search term "<?= esc($keyword) ?>".</p>
                    <p>Try using different keywords or browse our latest articles below.</p>
                    <a href="<?= site_url('blog') ?>" class="btn btn-primary mt-3">
                        <i class="bi bi-newspaper"></i> View All Articles
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <div class="blog-card-modern" data-aos="fade-up">
                        <?php if ($post->featured_image): ?>
                            <div class="blog-image-modern">
                                <img src="<?= base_url('assets/uploads/blog/' . $post->featured_image) ?>" 
                                     alt="<?= esc($post->title) ?>">
                            </div>
                        <?php endif; ?>
                        <div class="blog-content-modern">
                            <div class="blog-meta-modern">
                                <span class="meta-date">
                                    <i class="bi bi-calendar"></i> <?= date('F d, Y', strtotime($post->published_at)) ?>
                                </span>
                                <span class="meta-views">
                                    <i class="bi bi-eye"></i> <?= number_format($post->views) ?> views
                                </span>
                            </div>
                            <h2 class="blog-title-modern">
                                <a href="<?= site_url('blog/' . $post->slug) ?>"><?= esc($post->title) ?></a>
                            </h2>
                            <p class="blog-excerpt-modern">
                                <?= esc($post->excerpt ?: substr(strip_tags($post->content), 0, 150)) ?>...
                            </p>
                            <div class="blog-footer-modern">
                                <a href="<?= site_url('blog/' . $post->slug) ?>" class="btn-read-more">
                                    Read Article <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Search Widget -->
            <div class="sidebar-widget">
                <div class="widget-header">
                    <i class="bi bi-search"></i>
                    <h4>Search Again</h4>
                </div>
                <div class="widget-body">
                    <form action="<?= site_url('blog/search') ?>" method="get">
                        <div class="search-input-group">
                            <input type="text" name="q" class="form-control" placeholder="Search articles..." value="<?= esc($keyword) ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Popular Posts Widget -->
            <?php if (!empty($popular)): ?>
                <div class="sidebar-widget">
                    <div class="widget-header">
                        <i class="bi bi-fire"></i>
                        <h4>Most Popular</h4>
                    </div>
                    <div class="widget-body p-0">
                        <div class="popular-posts-list">
                            <?php foreach ($popular as $index => $p): ?>
                                <a href="<?= site_url('blog/' . $p->slug) ?>" class="popular-item">
                                    <div class="popular-rank"><?= $index + 1 ?></div>
                                    <div class="popular-content">
                                        <div class="popular-title"><?= esc($p->title) ?></div>
                                        <div class="popular-meta">
                                            <i class="bi bi-eye"></i> <?= number_format($p->views) ?> views
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Archives Widget -->
            <?php if (!empty($archives)): ?>
                <div class="sidebar-widget">
                    <div class="widget-header">
                        <i class="bi bi-archive"></i>
                        <h4>Archives</h4>
                    </div>
                    <div class="widget-body p-0">
                        <div class="archives-list">
                            <?php foreach ($archives as $archive): ?>
                                <a href="<?= site_url('blog/archive/' . $archive->month) ?>" class="archive-item">
                                    <span class="archive-month">
                                        <i class="bi bi-calendar-month"></i> <?= date('F Y', strtotime($archive->month . '-01')) ?>
                                    </span>
                                    <span class="archive-count"><?= $archive->total ?> posts</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #FFFFFF 0%, #F8F4E9 100%);
    padding: 3rem 0;
    text-align: center;
    border-bottom: 1px solid #e9ecef;
}

.hero-badge {
    display: inline-block;
    background: rgba(191, 10, 48, 0.1);
    color: #BF0A30;
    padding: 0.25rem 1rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.hero-section h1 {
    font-size: 2rem;
    color: #002868;
    margin-bottom: 0.5rem;
}

.hero-section .lead {
    font-size: 1rem;
    color: #6c757d;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 16px;
    border: 1px solid #e9ecef;
}

.empty-state i {
    font-size: 3rem;
    color: #dee2e6;
    margin-bottom: 1rem;
}

.empty-state h4 {
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #6c757d;
}

/* Blog Card Modern */
.blog-card-modern {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 2rem;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.blog-card-modern:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.blog-image-modern {
    height: 240px;
    overflow: hidden;
}

.blog-image-modern img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.blog-card-modern:hover .blog-image-modern img {
    transform: scale(1.03);
}

.blog-content-modern {
    padding: 1.5rem;
}

.blog-meta-modern {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    font-size: 0.8rem;
    color: #6c757d;
}

.blog-meta-modern i {
    margin-right: 0.25rem;
}

.blog-title-modern {
    font-size: 1.5rem;
    margin-bottom: 0.75rem;
}

.blog-title-modern a {
    color: #2c3e50;
    text-decoration: none;
    transition: color 0.2s ease;
}

.blog-title-modern a:hover {
    color: #002868;
}

.blog-excerpt-modern {
    color: #6c757d;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.btn-read-more {
    color: #002868;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s ease;
}

.btn-read-more:hover {
    color: #BF0A30;
}

/* Sidebar Widgets */
.sidebar-widget {
    background: white;
    border-radius: 16px;
    margin-bottom: 1.5rem;
    border: 1px solid #e9ecef;
    overflow: hidden;
}

.widget-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.widget-header i {
    color: #BF0A30;
    font-size: 1.2rem;
}

.widget-header h4 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
}

.widget-body {
    padding: 1.25rem;
}

/* Search Input */
.search-input-group {
    display: flex;
    gap: 0.5rem;
}

.search-input-group .form-control {
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

/* Popular Posts */
.popular-posts-list {
    display: flex;
    flex-direction: column;
}

.popular-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.25rem;
    text-decoration: none;
    border-bottom: 1px solid #e9ecef;
    transition: background 0.2s ease;
}

.popular-item:hover {
    background: #f8f9fa;
}

.popular-rank {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #002868 0%, #BF0A30 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 0.9rem;
}

.popular-content {
    flex: 1;
}

.popular-title {
    font-size: 0.85rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.popular-meta {
    font-size: 0.7rem;
    color: #6c757d;
}

/* Archives */
.archives-list {
    display: flex;
    flex-direction: column;
}

.archive-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1.25rem;
    text-decoration: none;
    border-bottom: 1px solid #e9ecef;
    transition: background 0.2s ease;
}

.archive-item:hover {
    background: #f8f9fa;
}

.archive-month {
    color: #2c3e50;
    font-size: 0.85rem;
}

.archive-month i {
    margin-right: 0.5rem;
    color: #BF0A30;
}

.archive-count {
    background: #e9ecef;
    padding: 0.2rem 0.6rem;
    border-radius: 20px;
    font-size: 0.7rem;
    color: #6c757d;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section h1 {
        font-size: 1.5rem;
    }
    
    .blog-title-modern {
        font-size: 1.2rem;
    }
    
    .blog-image-modern {
        height: 180px;
    }
}
</style>

<?= $this->endSection() ?>