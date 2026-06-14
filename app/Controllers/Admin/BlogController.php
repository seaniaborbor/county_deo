<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogModel;
use App\Services\AuditService;

class BlogController extends BaseController
{
    protected $blogModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->blogModel = new BlogModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * List blog posts
     */
    public function index()
    {
        $status = $this->request->getGet('status');
        
        if ($status) {
            $posts = $this->blogModel->where('status', $status)->orderBy('created_at', 'DESC')->findAll();
        } else {
            $posts = $this->blogModel->orderBy('created_at', 'DESC')->findAll();
        }
        
        $data = [
            'title' => 'Blog Management',
            'page_title' => 'Manage Blog Posts',
            'posts' => $posts,
            'current_status' => $status
        ];
        
        return view('admin/blog/index', $data);
    }
    
    /**
     * Create blog post form
     */
    public function create()
    {
        $data = [
            'title' => 'Create Blog Post',
            'page_title' => 'Write New Article'
        ];
        
        return view('admin/blog/create', $data);
    }
    
    /**
     * Store blog post
     */
    public function store()
    {
        $slug = url_title($this->request->getPost('title'), '-', true);
        
        $rules = [
            'title' => 'required|min_length[5]|max_length[255]',
            'content' => 'required|min_length[20]',
            'status' => 'required|in_list[draft,published,archived]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $data = [
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'author_id' => session('user_id'),
            'status' => $this->request->getPost('status'),
            'published_at' => $this->request->getPost('status') == 'published' ? date('Y-m-d H:i:s') : null
        ];
        
        // Handle featured image upload
        $file = $this->request->getFile('featured_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = 'blog_' . time() . '_' . $file->getRandomName();
            $uploadPath = FCPATH . 'assets/uploads/blog/';
            
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            $file->move($uploadPath, $newName);
            $data['featured_image'] = $newName;
        }
        
        if ($this->blogModel->insert($data)) {
            $id = $this->blogModel->getInsertID();
            $this->auditService->logCreate('blog', $id, 'Created blog post: ' . $data['title']);
            
            return redirect()->to('/admin/blog')
                ->with('success', 'Blog post created successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to create blog post.')
                ->withInput();
        }
    }
    
    /**
     * Edit blog post form
     */
    public function edit($id = null)
    {
        $post = $this->blogModel->find($id);
        
        if (!$post) {
            return redirect()->to('/admin/blog')->with('error', 'Blog post not found.');
        }
        
        $data = [
            'title' => 'Edit Blog Post',
            'page_title' => 'Edit Article',
            'post' => $post
        ];
        
        return view('admin/blog/edit', $data);
    }
    
    /**
     * Update blog post
     */
    public function update($id = null)
    {
        $post = $this->blogModel->find($id);
        
        if (!$post) {
            return redirect()->to('/admin/blog')->with('error', 'Blog post not found.');
        }
        
        $slug = url_title($this->request->getPost('title'), '-', true);
        
        $rules = [
            'title' => 'required|min_length[5]|max_length[255]',
            'content' => 'required|min_length[20]',
            'status' => 'required|in_list[draft,published,archived]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $data = [
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'status' => $this->request->getPost('status'),
            'published_at' => $this->request->getPost('status') == 'published' && $post->status != 'published' ? date('Y-m-d H:i:s') : $post->published_at
        ];
        
        // Handle featured image upload
        $file = $this->request->getFile('featured_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Delete old image
            if ($post->featured_image && file_exists(FCPATH . 'assets/uploads/blog/' . $post->featured_image)) {
                unlink(FCPATH . 'assets/uploads/blog/' . $post->featured_image);
            }
            
            $newName = 'blog_' . time() . '_' . $file->getRandomName();
            $uploadPath = FCPATH . 'assets/uploads/blog/';
            $file->move($uploadPath, $newName);
            $data['featured_image'] = $newName;
        }
        
        if ($this->blogModel->update($id, $data)) {
            $this->auditService->logUpdate('blog', $id, 'Updated blog post: ' . $data['title']);
            
            return redirect()->to('/admin/blog')
                ->with('success', 'Blog post updated successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to update blog post.')
                ->withInput();
        }
    }
    
    /**
     * Delete blog post
     */
    public function delete($id = null)
    {
        $post = $this->blogModel->find($id);
        
        if (!$post) {
            return $this->response->setJSON(['success' => false, 'message' => 'Blog post not found.']);
        }
        
        // Delete featured image
        if ($post->featured_image && file_exists(FCPATH . 'assets/uploads/blog/' . $post->featured_image)) {
            unlink(FCPATH . 'assets/uploads/blog/' . $post->featured_image);
        }
        
        if ($this->blogModel->delete($id)) {
            $this->auditService->logDelete('blog', $id, 'Deleted blog post: ' . $post->title);
            return $this->response->setJSON(['success' => true, 'message' => 'Blog post deleted successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete blog post.']);
        }
    }
}