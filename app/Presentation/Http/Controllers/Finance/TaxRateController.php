<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\TaxRate\Actions\CreateTaxRateAction;
use App\Application\Finance\TaxRate\Actions\DeleteTaxRateAction;
use App\Application\Finance\TaxRate\Actions\GetTaxRateAction;
use App\Application\Finance\TaxRate\Actions\ListTaxRateAction;
use App\Application\Finance\TaxRate\Actions\UpdateTaxRateAction;
use App\Application\Finance\TaxRate\DTOs\TaxRateData;
use App\Infrastructure\Finance\TaxRate\Models\TaxRateModel;
use App\Presentation\Http\Requests\Finance\TaxRate\StoreTaxRateRequest;
use App\Presentation\Http\Requests\Finance\TaxRate\UpdateTaxRateRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\TaxRateResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class TaxRateController
{
    public function index(ListRequest $request, ListTaxRateAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            TaxRateResource::class,
        );
    }

    public function store(StoreTaxRateRequest $request, CreateTaxRateAction $action): JsonResponse
    {
        $entity = $action->handle(TaxRateData::fromArray($request->validated()));

        return ApiResponse::success(new TaxRateResource($entity), __(':name created.', ['name' => 'Tax Rate']), 201);
    }

    public function show(TaxRateModel $record, GetTaxRateAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new TaxRateResource($entity));
    }

    public function update(TaxRateModel $record, UpdateTaxRateRequest $request, UpdateTaxRateAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), TaxRateData::fromArray($request->validated()));

        return ApiResponse::success(new TaxRateResource($entity), __(':name updated.', ['name' => 'Tax Rate']));
    }

    public function destroy(TaxRateModel $record, DeleteTaxRateAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Tax Rate']));
    }
}
