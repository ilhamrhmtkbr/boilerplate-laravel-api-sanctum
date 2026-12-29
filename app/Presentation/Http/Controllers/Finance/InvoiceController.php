<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\Invoice\Actions\CreateInvoiceAction;
use App\Application\Finance\Invoice\Actions\DeleteInvoiceAction;
use App\Application\Finance\Invoice\Actions\GetInvoiceAction;
use App\Application\Finance\Invoice\Actions\ListInvoiceAction;
use App\Application\Finance\Invoice\Actions\UpdateInvoiceAction;
use App\Application\Finance\Invoice\DTOs\InvoiceData;
use App\Infrastructure\Finance\Invoice\Models\InvoiceModel;
use App\Presentation\Http\Requests\Finance\Invoice\StoreInvoiceRequest;
use App\Presentation\Http\Requests\Finance\Invoice\UpdateInvoiceRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\InvoiceResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class InvoiceController
{
    public function index(ListRequest $request, ListInvoiceAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            InvoiceResource::class,
        );
    }

    public function store(StoreInvoiceRequest $request, CreateInvoiceAction $action): JsonResponse
    {
        $entity = $action->handle(InvoiceData::fromArray($request->validated()));

        return ApiResponse::success(new InvoiceResource($entity), __(':name created.', ['name' => 'Invoice']), 201);
    }

    public function show(InvoiceModel $record, GetInvoiceAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new InvoiceResource($entity));
    }

    public function update(InvoiceModel $record, UpdateInvoiceRequest $request, UpdateInvoiceAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), InvoiceData::fromArray($request->validated()));

        return ApiResponse::success(new InvoiceResource($entity), __(':name updated.', ['name' => 'Invoice']));
    }

    public function destroy(InvoiceModel $record, DeleteInvoiceAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Invoice']));
    }
}
