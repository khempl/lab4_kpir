<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'external_id' => $this->external_id,
            'fiscal_sign' => $this->fiscal_sign,
            'status' => $this->status,
            'fiscalized_at' => $this->fiscalized_at,
        ];
    }
}