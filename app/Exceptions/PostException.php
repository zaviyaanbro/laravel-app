<?php

namespace App\Exceptions;

use Exception;

class PostException extends Exception
{
    //
    public string $message;
    protected int $status;
    public function __construct(){
        $this->message = 'post posting have been intrupted';
        $this->status = 402;
    }
}
