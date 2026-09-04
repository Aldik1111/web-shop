<?php

namespace App\Exceptions;

use App\Exceptions\DomainException;


class OrderNotCancelableException extends DomainException
{
    protected $message = "This item out of stock";
}
