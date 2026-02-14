<?php

namespace App\Models;

use Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Posts;
use App\Models\AccountInteractivity;
use App\models\notifications;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute as EloquentAttribute;

class UserAccount extends Model
{
    //
    use HasFactory;
    use Notifiable;

<<<<<<< HEAD
    protected $fillable = ['image' , 'name'];
    protected $hidden = ['user_id'];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
 
    protected function name(): EloquentAttribute{
        return EloquentAttribute::make(
            get : fn($value)=> ucwords($value),
        );
=======
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
>>>>>>> 53411c8049b8a2b021c0ed844c4d91a60bedad49
    }

    public function followers()
    {
        return $this->hasMany(AccountInteractivity::class, 'followings');
    }

    public function followings()
    {
        return $this->hasMany(AccountInteractivity::class, 'followers');
    }

    public function followingAccounts()
    {
        return $this->belongsToMany(UserAccount::class, 'account_interactivities', 'followers', 'followings');
    }

    public function followerAccounts()
    {
        return $this->belongsToMany(UserAccount::class, 'account_interactivities', 'followings', 'followers');
    }

    public function posts()
    {
        return $this->hasMany(Posts::class, 'account_id');
    }

    public function LikePosts()
    {
        return $this->hasMany(likes::class, 'account_id');
    }

    public function BookmarkPosts()
    {
        return $this->hasMany(Bookmark::class, 'account_id');
    }

    public function notifications()
    {
        return $this->morphMany(notifications::class, 'notifiable'); 
    }
}
