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
        $cacheKey = 'fetchPosts_page_' . $pageNum;
        return Cache::remember($cacheKey, 60, function () use ($pageNum) {
            $limit = 7;
            return Posts::with('useracc')->latest()->skip(($pageNum - 1) * $limit)->take($limit)->get() ?? null;
        });

    }

}
