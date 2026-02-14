<?php

namespace App\Services;
use App\Interfaces\SMSinterface;

class SMSServiceContainer implements SMSinterface
{
   public function send($user , $message) :bool {
    return true;
   }
}
