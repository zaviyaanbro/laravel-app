<?php

namespace App\Exceptions;

use Exception;

class PostException extends Exception
{
    //
    public string $message;
    protected int $status;
    public function __construct($message, $status = 402)
    {
        $this->message = $message;
        $this->status = $status;
    }
    public function getStatus(): int
    {
        return $this->status;
    }
}
