<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'payment_registry_id' => $this->payment_registry_id,
            'payer_name' => $this->payer_name,
            'amount' => (float) $this->amount,
            'payment_date' => $this->payment_date,
            'status' => $this->status,
            'receipt' => new ReceiptResource($this->whenLoaded('receipt')),
        ];
    }
}