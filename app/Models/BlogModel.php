<?php

namespace App\Models;

use CodeIgniter\Model;

class BlogModel extends Model
{
    protected $table = 'blog_posts';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'author_id',
        'status',
        'views',
        'published_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'title' => 'required|min_length[5]|max_length[255]',
        'slug' => 'required',
        'content' => 'required|min_length[20]',
    ];

    /**
     * Get published posts
     */
    public function getPublished($limit = null, $offset = 0)
    {
        $this->where('status', 'published')
             ->where('published_at <=', date('Y-m-d H:i:s'))
             ->orderBy('published_at', 'DESC');
        
        if ($limit) {
            $this->limit($limit, $offset);
        }
        
        return $this->findAll();
    }

    /**
     * Get latest posts
     */
    public function getLatest($limit = 3)
    {
        return $this->where('status', 'published')
            ->where('published_at <=', date('Y-m-d H:i:s'))
            ->orderBy('published_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get post by slug
     */
    public function getBySlug($slug)
    {
        $post = $this->where('slug', $slug)
            ->where('status', 'published')
            ->first();
        
        if ($post) {
            // Increment views
            $this->update($post->id, ['views' => $post->views + 1]);
        }
        
        return $post;
    }

    /**
     * Get popular posts
     */
    public function getPopular($limit = 5)
    {
        return $this->where('status', 'published')
            ->orderBy('views', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Search posts
     */
    public function search($keyword)
    {
        return $this->where('status', 'published')
            ->groupStart()
                ->like('title', $keyword)
                ->orLike('content', $keyword)
                ->orLike('excerpt', $keyword)
            ->groupEnd()
            ->orderBy('published_at', 'DESC')
            ->findAll();
    }

    /**
     * Get archive by month
     */
    public function getArchives()
    {
        return $this->select("DATE_FORMAT(published_at, '%Y-%m') as month, COUNT(*) as total")
            ->where('status', 'published')
            ->where('published_at IS NOT NULL')
            ->groupBy("DATE_FORMAT(published_at, '%Y-%m')")
            ->orderBy('month', 'DESC')
            ->findAll();
    }
}