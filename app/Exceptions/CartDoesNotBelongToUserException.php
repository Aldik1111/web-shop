<?php

namespace App\Exceptions;

use App\Exceptions\DomainException;


class CartDoesNotBelongToUserException extends DomainException
{
    protected $message = "Cart does not delong to user";
}
