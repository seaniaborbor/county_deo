<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BlogModel;

class BlogApiController extends BaseController
{
    public function latest()
    {
        $blogModel = new BlogModel();
        $posts = $blogModel->getLatest(3);
        
        foreach ($posts as $post) {
            $post->image_url = $post->featured_image ? base_url('assets/uploads/blog/' . $post->featured_image) : null;
        }
        
        return $this->response->setJSON($posts);
    }
}