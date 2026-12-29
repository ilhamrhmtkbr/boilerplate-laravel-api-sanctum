<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\Payment\Actions\CreatePaymentAction;
use App\Application\Finance\Payment\Actions\DeletePaymentAction;
use App\Application\Finance\Payment\Actions\GetPaymentAction;
use App\Application\Finance\Payment\Actions\ListPaymentAction;
use App\Application\Finance\Payment\Actions\UpdatePaymentAction;
use App\Application\Finance\Payment\DTOs\PaymentData;
use App\Infrastructure\Finance\Payment\Models\PaymentModel;
use App\Presentation\Http\Requests\Finance\Payment\StorePaymentRequest;
use App\Presentation\Http\Requests\Finance\Payment\UpdatePaymentRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\PaymentResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PaymentController
{
    public function index(ListRequest $request, ListPaymentAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PaymentResource::class,
        );
    }

    public function store(StorePaymentRequest $request, CreatePaymentAction $action): JsonResponse
    {
        $entity = $action->handle(PaymentData::fromArray($request->validated()));

        return ApiResponse::success(new PaymentResource($entity), __(':name created.', ['name' => 'Payment']), 201);
    }

    public function show(PaymentModel $record, GetPaymentAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PaymentResource($entity));
    }

    public function update(PaymentModel $record, UpdatePaymentRequest $request, UpdatePaymentAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PaymentData::fromArray($request->validated()));

        return ApiResponse::success(new PaymentResource($entity), __(':name updated.', ['name' => 'Payment']));
    }

    public function destroy(PaymentModel $record, DeletePaymentAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Payment']));
    }
}
