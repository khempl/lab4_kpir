<?php

namespace App\Services;

use App\Exceptions\PaymentAlreadyFiscalizedException;
use App\Exceptions\PaymentNotFoundException;
use App\Models\Payment;
use App\Repositories\PaymentRepository;
use App\Repositories\ReceiptRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private PaymentRepository $payments,
        private ReceiptRepository $receipts,
    ) {
    }

    public function list(?string $status = null): Collection
    {
        return $status
            ? $this->payments->getByStatus($status)
            : $this->payments->all();
    }

    public function get(int $id): Payment
    {
        $payment = $this->payments->find($id);
        if (!$payment) {
            throw new PaymentNotFoundException($id);
        }
        return $payment->load('receipt');
    }

    public function create(array $data): Payment
    {
        return $this->payments->create($data)->refresh();
    }

    public function update(int $id, array $data): Payment
    {
        $this->get($id);
        $this->payments->update($id, $data);
        return $this->get($id);
    }

    public function delete(int $id): void
    {
        $this->get($id);
        $this->payments->delete($id);
    }

    public function fiscalize(int $id): Payment
    {
        return DB::transaction(function () use ($id) {
            $payment = $this->get($id);

            if ($payment->status === 'fiscalized' || $payment->receipt !== null) {
                throw new PaymentAlreadyFiscalizedException($id);
            }

            //имитация ответа облачной кассы Orange Data
            $this->receipts->create([
                'payment_id' => $payment->id,
                'external_id' => (string) Str::uuid(),
                'fiscal_sign' => (string) random_int(1000000000, 9999999999),
                'status' => 'fiscalized',
                'fiscalized_at' => now(),
            ]);

            $this->payments->update($payment->id, ['status' => 'fiscalized']);

            return $this->get($id);
        });
    }
}