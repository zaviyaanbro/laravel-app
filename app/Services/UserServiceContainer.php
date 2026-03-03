<?php

namespace App\Services;

use App\Interfaces\userRepositoryinterface;
use Auth;
use Event;
use Illuminate\Auth\Events\Registered;

class UserServiceContainer
{
    protected userRepositoryinterface $repo;
    public function __construct(userRepositoryinterface $repo)
    {
        $this->repo = $repo;
    }
    public function registerUser($userdata)
    {
       $newuser = $this->repo->create($userdata);
        // Auth::login($newuser);
        Event::dispatch(new Registered($newuser));
    }
}
