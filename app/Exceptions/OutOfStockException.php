<?php

namespace App\Exceptions;

use App\Exceptions\DomainException;


class OutOfStockException extends DomainException
{
    protected $message = "This item out of stock";
}
