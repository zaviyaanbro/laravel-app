<?php

namespace App\Repositories;

use App\Interfaces\userRepositoryinterface;
use App\Models\User;

class userRepository implements userRepositoryinterface
{
    /**
     * Create a new class instance.
     */
    public function create(array $data){
        $registerUser = User::create($data);
        $registerUser;
    }

    public function findByEmail(string $email):mixed{
        $findEmail = User::findOrFail($email);
        return $findEmail;
    }
}
