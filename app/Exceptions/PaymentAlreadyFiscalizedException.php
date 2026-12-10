<?php

namespace App\Exceptions;

use RuntimeException;

class PaymentAlreadyFiscalizedException extends RuntimeException
{
    public function __construct(int $id)
    {
        parent::__construct("Платёж с id={$id} уже фискализирован");
    }
}