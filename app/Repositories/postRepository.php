<?php

namespace App\Repositories;

use App\Interfaces\PostInterface;
use App\Models\Posts;
use Illuminate\Support\Facades\Cache;

class postRepository implements PostInterface
{

    public function createPost(array $data): bool
    {
        // dd($data);
        Cache::remember('createPost', 60, function () use ($data) {
            Posts::create([
                'image' => $data['image'],
                'text' => $data['text'],
                'account_id' => $data['account_id']
            ]);
        });
        return true;
    }

    public function fetchPosts(int $pageNum): mixed
    {

    }

}
