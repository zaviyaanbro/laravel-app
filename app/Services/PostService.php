<?php

namespace App\Services;

use App\Exceptions\PostException;
use App\Interfaces\PostInterface;

class PostService
{
    protected PostInterface $post;
    public function __construct(PostInterface $post)
    {
        $this->post = $post;
    }
    public function createPosts($data): bool
    {
        if (!empty($data)) {
            $this->post->createPost($data);
            return true;
        } else {
            return false;
        }
    }
    public function fetchPosts($pageNum): mixed
    {
        if (!empty($pageNum)) {
            return $this->post->fetchPosts($pageNum);
        } else {
            throw new PostException('no page number provided');
        }
    }
}
