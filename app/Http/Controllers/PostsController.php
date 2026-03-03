<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use App\Models\UserAccount;
use App\Services\PostService;
use Auth;
use Exception;
use Illuminate\Http\Request;
use App\jobs\Postjob;

class PostsController extends Controller
{
    //
    public function insertpostdata(Request $request, PostService $service)
    {
        try {
            $user_id = Auth::id();
            if ($user_id) {
                $account_id = UserAccount::where('user_id', $user_id)->first();
                // $post->text = $request->input('post_text');

                if ($request->hasFile('post_image')) {
                    $imagePath = $request->file('post_image')->store('posts', 'public');
                    $imageUrl = asset('storage/' . $imagePath);
                    // $post->image = $imageUrl;
                }
                // $post->account_id = $account_id->id;
                // $post->save();
                $data = [
                    'image' => $imageUrl ?? null,
                    'text' => $request->input('post_text'),
                    'account_id' => $account_id->id ?? null
                ];
                $createPost = $service->createPosts($data);
                if($createPost){
                    return response()->json([
                    'posting' => 'success'
                ]);
                }else{
                    return response()->json([
                        'posting' => 'failed'
                    ]);
                }
            } else {
                throw new Exception('session expired');
            }
        } catch (Exception $e) {
            return response()->json([
                'err' => $e->getMessage()
            ]);
        }
        ;
    }

    public function loadposts($pageNum)
    {
        try {
            $page = $pageNum;
            $limit = 7;
            $user = UserAccount::where('user_id', session('user_id'))->first();
            $posts = Posts::with('useracc')->latest()->skip(($page - 1) * $limit)->take($limit)->get() ?? null;
            if ($posts->isNotEmpty()) {
                $data = ['posts' => $posts, 'authuser' => $user];
                return $this->jsonResponse($data, 'fetched sucesfully', 200);
            } else {
                return $this->jsonResponse([], 'no posts yet', 200);
            }
        } catch (Exception $e) {
            return response()->json([
                'err' => $e->getMessage()
            ]);
        }
    }
}
