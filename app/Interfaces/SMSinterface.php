<?php

namespace App\Interfaces;

interface SMSinterface
{
    //
    protected function send($user , $message) :bool;
}
