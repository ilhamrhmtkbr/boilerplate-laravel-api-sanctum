<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Application\Sales\Quotation\Actions\CreateQuotationAction;
use App\Application\Sales\Quotation\Actions\DeleteQuotationAction;
use App\Application\Sales\Quotation\Actions\GetQuotationAction;
use App\Application\Sales\Quotation\Actions\ListQuotationAction;
use App\Application\Sales\Quotation\Actions\UpdateQuotationAction;
use App\Application\Sales\Quotation\DTOs\QuotationData;
use App\Infrastructure\Sales\Quotation\Models\QuotationModel;
use App\Presentation\Http\Requests\Sales\Quotation\StoreQuotationRequest;
use App\Presentation\Http\Requests\Sales\Quotation\UpdateQuotationRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Sales\QuotationResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class QuotationController
{
    public function index(ListRequest $request, ListQuotationAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            QuotationResource::class,
        );
    }

    public function store(StoreQuotationRequest $request, CreateQuotationAction $action): JsonResponse
    {
        $entity = $action->handle(QuotationData::fromArray($request->validated()));

        return ApiResponse::success(new QuotationResource($entity), __(':name created.', ['name' => 'Quotation']), 201);
    }

    public function show(QuotationModel $record, GetQuotationAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new QuotationResource($entity));
    }

    public function update(QuotationModel $record, UpdateQuotationRequest $request, UpdateQuotationAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), QuotationData::fromArray($request->validated()));

        return ApiResponse::success(new QuotationResource($entity), __(':name updated.', ['name' => 'Quotation']));
    }

    public function destroy(QuotationModel $record, DeleteQuotationAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Quotation']));
    }
}
