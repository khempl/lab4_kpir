<?php

namespace App\Repositories;

use App\Models\Receipt;

class ReceiptRepository
{
    public function create(array $data): Receipt
    {
        return Receipt::create($data);
    }
}