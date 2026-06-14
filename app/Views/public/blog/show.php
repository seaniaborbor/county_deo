<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="hero-badge">
                    <i class="bi bi-newspaper"></i> Blog Article
                </div>
                <h1><?= esc($post->title) ?></h1>
                <div class="hero-meta">
                    <span><i class="bi bi-calendar"></i> <?= date('F d, Y', strtotime($post->published_at)) ?></span>
                    <span><i class="bi bi-eye"></i> <?= number_format($post->views) ?> views</span>
                    <span><i class="bi bi-person"></i> District Education Office</span>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= site_url('/') ?>"><i class="bi bi-house"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('blog') ?>"><i class="bi bi-newspaper"></i> Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php
                        $max = 50;
                        $title = $post->title ?? '';
                        $short = mb_strlen($title) > $max ? mb_substr($title, 0, $max) . '...' : $title;
                        echo esc($short);
                    ?></li>
                </ol>
            </nav>
            
            <!-- Featured Image -->
            <?php if ($post->featured_image && file_exists(FCPATH . 'assets/uploads/blog/' . $post->featured_image)): ?>
                <div class="featured-image-wrapper">
                    <img src="<?= base_url('assets/uploads/blog/' . $post->featured_image) ?>" 
                         alt="<?= esc($post->title) ?>" 
                         class="featured-image">
                    <div class="image-caption">Featured image for <?= esc($post->title) ?></div>
                </div>
            <?php endif; ?>
            
            <!-- Article Content -->
            <article class="article-content">
                <div class="article-body">
                    <?= $post->content ?>
                </div>
                
                <!-- Article Footer -->
                <div class="article-footer">
                    <div class="article-tags">
                        <i class="bi bi-tag"></i>
                        <span>Announcement</span>
                        <span>Education</span>
                        <span>DEO News</span>
                    </div>
                    
                    <div class="share-section">
                        <span class="share-label">Share this article:</span>
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>" 
                               target="_blank" class="share-btn facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?= urlencode(current_url()) ?>&text=<?= urlencode($post->title) ?>" 
                               target="_blank" class="share-btn twitter">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(current_url()) ?>" 
                               target="_blank" class="share-btn linkedin">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="https://wa.me/?text=<?= urlencode($post->title . ' - ' . current_url()) ?>" 
                               target="_blank" class="share-btn whatsapp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                            <a href="mailto:?subject=<?= urlencode($post->title) ?>&body=<?= urlencode(current_url()) ?>" 
                               class="share-btn email">
                                <i class="bi bi-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
            
            <!-- Navigation Links -->
            <div class="post-navigation">
                <div class="nav-prev">
                    <i class="bi bi-arrow-left"></i>
                    <div>
                        <span>Previous Article</span>
                        <a href="<?= site_url('blog') ?>">Back to Blog</a>
                    </div>
                </div>
                <div class="nav-next">
                    <div>
                        <span>Next Article</span>
                        <a href="<?= site_url('blog') ?>">All Articles →</a>
                    </div>
                </div>
            </div>
            
            <!-- Related Posts Section -->
            <div class="related-posts">
                <h3><i class="bi bi-collection"></i> You Might Also Like</h3>
                <div class="row g-4" id="relatedPosts">
                    <div class="col-12 text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Back to Blog Button -->
            <div class="text-center mt-4">
                <a href="<?= site_url('blog') ?>" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-left"></i> Back to All Articles
                </a>
            </div>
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
    font-size: 2.5rem;
    color: #002868;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
}

.hero-meta {
    display: flex;
    justify-content: center;
    gap: 1.5rem;
    font-size: 0.85rem;
    color: #6c757d;
}

.hero-meta i {
    margin-right: 0.25rem;
    color: #BF0A30;
}

/* Breadcrumb */
.breadcrumb {
    background: #f8f9fa;
    padding: 0.75rem 1rem;
    border-radius: 8px;
}

.breadcrumb-item a {
    color: #002868;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: #BF0A30;
}

.breadcrumb-item.active {
    color: #6c757d;
}

/* Featured Image */
.featured-image-wrapper {
    margin-bottom: 2rem;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
}

.featured-image {
    width: 100%;
    max-height: 450px;
    object-fit: cover;
}

.image-caption {
    padding: 0.75rem;
    font-size: 0.8rem;
    color: #6c757d;
    background: #f8f9fa;
    text-align: center;
}

/* Article Content */
.article-content {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    border: 1px solid #e9ecef;
    margin-bottom: 2rem;
}

.article-body {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #2c3e50;
}

.article-body h2 {
    font-size: 1.75rem;
    margin-top: 1.5rem;
    margin-bottom: 1rem;
    color: #002868;
    font-family: 'Playfair Display', serif;
}

.article-body h3 {
    font-size: 1.4rem;
    margin-top: 1.25rem;
    margin-bottom: 0.75rem;
    color: #002868;
}

.article-body p {
    margin-bottom: 1rem;
}

.article-body img {
    max-width: 100%;
    border-radius: 12px;
    margin: 1rem 0;
}

.article-body blockquote {
    background: #f8f9fa;
    border-left: 4px solid #BF0A30;
    padding: 1rem 1.5rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #6c757d;
}

.article-body ul, .article-body ol {
    margin-bottom: 1rem;
    padding-left: 1.5rem;
}

.article-body li {
    margin-bottom: 0.5rem;
}

/* Article Footer */
.article-footer {
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
}

.article-tags {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.article-tags i {
    color: #BF0A30;
}

.article-tags span {
    background: #f8f9fa;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    color: #6c757d;
}

.share-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}

.share-label {
    font-size: 0.85rem;
    color: #6c757d;
}

.share-buttons {
    display: flex;
    gap: 0.5rem;
}

.share-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    text-decoration: none;
    font-size: 1rem;
}

.share-btn.facebook {
    background: #1877f2;
    color: white;
}

.share-btn.twitter {
    background: #1da1f2;
    color: white;
}

.share-btn.linkedin {
    background: #0077b5;
    color: white;
}

.share-btn.whatsapp {
    background: #25d366;
    color: white;
}

.share-btn.email {
    background: #6c757d;
    color: white;
}

.share-btn:hover {
    transform: translateY(-2px);
    opacity: 0.9;
}

/* Post Navigation */
.post-navigation {
    display: flex;
    justify-content: space-between;
    margin-bottom: 2rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 12px;
}

.nav-prev, .nav-next {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.nav-prev i, .nav-next i {
    font-size: 1.2rem;
    color: #002868;
}

.nav-prev span, .nav-next span {
    font-size: 0.7rem;
    color: #6c757d;
    display: block;
}

.nav-prev a, .nav-next a {
    font-size: 0.85rem;
    font-weight: 600;
    color: #002868;
    text-decoration: none;
}

.nav-prev a:hover, .nav-next a:hover {
    color: #BF0A30;
}

/* Related Posts */
.related-posts {
    background: #f8f9fa;
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
}

.related-posts h3 {
    font-size: 1.25rem;
    margin-bottom: 1.5rem;
    color: #002868;
}

.related-posts h3 i {
    color: #BF0A30;
    margin-right: 0.5rem;
}

.related-post-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    height: 100%;
}

.related-post-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
}

.related-post-image {
    height: 150px;
    overflow: hidden;
}

.related-post-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.related-post-content {
    padding: 1rem;
}

.related-post-title {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.related-post-title a {
    color: #2c3e50;
    text-decoration: none;
}

.related-post-title a:hover {
    color: #002868;
}

.related-post-date {
    font-size: 0.7rem;
    color: #6c757d;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section h1 {
        font-size: 1.75rem;
    }
    
    .hero-meta {
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    
    .article-content {
        padding: 1rem;
    }
    
    .article-body {
        font-size: 0.95rem;
    }
    
    .share-section {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .post-navigation {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .nav-prev, .nav-next {
        justify-content: center;
    }
}
</style>

<script>
// Load related posts
fetch('<?= site_url('api/blog/related/' . $post->id) ?>')
    .then(response => response.json())
    .then(data => {
        const container = document.getElementById('relatedPosts');
        if (data.length === 0) {
            container.innerHTML = '<div class="col-12 text-center"><p class="text-muted">No related articles found.</p></div>';
            return;
        }
        
        let html = '';
        data.forEach(blog => {
            html += `
                <div class="col-md-4">
                    <div class="related-post-card">
                        <div class="related-post-image">
                            <img src="${blog.image_url || 'https://placehold.co/400x200/f8f9fa/002868?text=News'}" alt="${blog.title}">
                        </div>
                        <div class="related-post-content">
                            <div class="related-post-title">
                                <a href="<?= site_url('blog/') ?>/${blog.slug || blog.id}">${escapeHtml(blog.title)}</a>
                            </div>
                            <div class="related-post-date">
                                <i class="bi bi-calendar"></i> ${new Date(blog.created_at).toLocaleDateString()}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
    })
    .catch(error => {
        console.error('Error loading related posts:', error);
        document.getElementById('relatedPosts').innerHTML = '<div class="col-12 text-center"><p class="text-muted">Unable to load related articles.</p></div>';
    });

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>

<?= $this->endSection() ?>