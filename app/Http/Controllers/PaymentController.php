<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $service)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return PaymentResource::collection(
            $this->service->list($request->query('status'))
        );
    }

    public function show(int $id): PaymentResource
    {
        return new PaymentResource($this->service->get($id));
    }

    public function store(StorePaymentRequest $request): JsonResponse
    {
        $payment = $this->service->create($request->validated());
        return (new PaymentResource($payment))->response()->setStatusCode(201);
    }

    public function update(UpdatePaymentRequest $request, int $id): PaymentResource
    {
        return new PaymentResource($this->service->update($id, $request->validated()));
    }

    public function destroy(int $id): Response
    {
        $this->service->delete($id);
        return response()->noContent();
    }

    public function fiscalize(int $id): PaymentResource
    {
        return new PaymentResource($this->service->fiscalize($id));
    }
}