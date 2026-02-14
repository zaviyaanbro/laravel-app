<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use App\Models\UserAccount;
<<<<<<< HEAD
use Auth;
=======
use App\Models\notifications;
use Carbon\Carbon;
>>>>>>> 53411c8049b8a2b021c0ed844c4d91a60bedad49
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;


class NotifyController extends Controller
{
    //
    public function notifications(Request $request)
    {
        try {
<<<<<<< HEAD
            $acc = UserAccount::where('user_id', Auth::id())->first();
            $notifications = $acc->notifications()->latest()->get();
            if ($notifications->count() > 0){
                return throw new Exception ('no notification yet');
            }
=======
            $acc = UserAccount::where('user_id', session('user_id'))->first();
            $notifications = $acc->notifications()->latest()->get();
>>>>>>> 53411c8049b8a2b021c0ed844c4d91a60bedad49
            $result = $notifications->map(function ($notification) {
                $post = Posts::find($notification->data['post_id'] ?? null);
                $user_who_like = UserAccount::find($notification->data['id'] ?? null);
                return [
                    'post' => $post,
                    'user' => $user_who_like,
                    'message' => $notification->data['message'],
                    'timestamp' => $notification->created_at,
<<<<<<< HEAD
                ];
            });
            dd($result);
=======
                    'read_at' => $notification->read_at
                ];
            });
>>>>>>> 53411c8049b8a2b021c0ed844c4d91a60bedad49
            return response()->json($result);
        } catch (Exception $e) {
            return response()->json([
                'err' => 'something went wrong'
            ]);
        }
    }

<<<<<<< HEAD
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
=======
    public function readAllNotification (Request $request){
        $acc = UserAccount::where('user_id', session('user_id'))->first();
        if($request->boolean('mark')){
            $acc->unreadNotifications()->update(['read_at' => Carbon::now()]);
        }
    }
} 


>>>>>>> 53411c8049b8a2b021c0ed844c4d91a60bedad49
