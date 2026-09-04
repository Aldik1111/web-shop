<?php

namespace App\Exceptions;

use App\Exceptions\DomainException;

class ItLacksBalanceException extends DomainException
{
    protected $message = "Too low balance";
}
