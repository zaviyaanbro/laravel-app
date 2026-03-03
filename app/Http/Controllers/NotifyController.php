<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use App\Models\UserAccount;
use Auth;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;


class NotifyController extends Controller
{
    //
    public function notifications(Request $request)
    {
        try {
            $acc = UserAccount::where('user_id', Auth::id())->first();
            $notifications = $acc->notifications()->latest()->get();
            if ($notifications->count() > 0){
                return throw new Exception ('no notification yet');
            }
            $result = $notifications->map(function ($notification) {
                $post = Posts::find($notification->data['post_id'] ?? null);
                $user_who_like = UserAccount::find($notification->data['id'] ?? null);
                return [
                    'post' => $post,
                    'user' => $user_who_like,
                    'message' => $notification->data['message'],
                    'timestamp' => $notification->created_at,
                ];
            });
            dd($result);
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json([
                'err' => 'something went wrong'
            ]);
        }
    }

    public function readAllNotification(Request $request)
    {
        $acc = UserAccount::where('user_id', session('user_id'))->first();
        $acc->notifications()->whereNull('read_at')->update(['read_at' => now()]);
        return response()->json([
            'markAsRead' => true
        ]);
    }

    public function unreadnotifications() 
    {
        $acc = UserAccount::where('user_id', session('user_id'))->first();
        $unreadNotifications = $acc->notifications()->whereNull('read_at')->get();
        $unreadcount = $unreadNotifications->count();
        if(!$unreadNotifications->isEmpty()){
            return response()->json([
                'unRead' => true,
                'unreadcount' => $unreadcount
            ]);
        }else{
             return response()->json([
                'markAsRead' => false,
            ]);
        }

    }
}
