<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\BlogModel;

class BlogController extends BaseController
{
    protected $blogModel;
    
    public function __construct()
    {
        $this->blogModel = new BlogModel();
    }
    
    /**
     * Blog listing page
     */
    public function index()
    {
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 9;
        $offset = ($page - 1) * $perPage;
        
        $posts = $this->blogModel->getPublished($perPage, $offset);
        $total = $this->blogModel->where('status', 'published')->countAllResults();
        
        $data = [
            'title' => 'News & Blog',
            'page_title' => 'Latest News and Announcements',
            'posts' => $posts,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'popular' => $this->blogModel->getPopular(5),
            'archives' => $this->blogModel->getArchives()
        ];
        
        return view('public/blog/index', $data);
    }
    
    /**
     * Single blog post
     */
    public function show($slug = null)
    {
        $post = $this->blogModel->getBySlug($slug);
        
        if (!$post) {
            return redirect()->to('/blog')->with('error', 'Article not found.');
        }
        
        $data = [
            'title' => $post->title,
            'page_title' => $post->title,
            'post' => $post,
            'popular' => $this->blogModel->getPopular(5),
            'archives' => $this->blogModel->getArchives()
        ];
        
        return view('public/blog/show', $data);
    }
    
    /**
     * Search blog
     */
    public function search()
    {
        $keyword = $this->request->getGet('q');
        
        if (!$keyword) {
            return redirect()->to('/blog');
        }
        
        $posts = $this->blogModel->search($keyword);
        
        $data = [
            'title' => 'Search Results',
            'page_title' => 'Search: ' . esc($keyword),
            'posts' => $posts,
            'keyword' => $keyword,
            'total' => count($posts),
            'popular' => $this->blogModel->getPopular(5),
            'archives' => $this->blogModel->getArchives()
        ];
        
        return view('public/blog/search', $data);
    }
}