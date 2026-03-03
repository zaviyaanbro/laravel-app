<?php

namespace App\Interfaces;

interface PostInterface
{
    //
    public function createPost(array $data):bool;
    public function fetchPosts(int $pageNum):mixed;
}
