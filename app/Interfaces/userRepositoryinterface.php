<?php

namespace App\Interfaces;

interface userRepositoryinterface
{
    //
    public function create(array $data);
    public function findByEmail(string $email):mixed;
}
