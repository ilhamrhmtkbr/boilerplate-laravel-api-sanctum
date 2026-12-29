<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\FiscalYear\Actions\CreateFiscalYearAction;
use App\Application\Finance\FiscalYear\Actions\DeleteFiscalYearAction;
use App\Application\Finance\FiscalYear\Actions\GetFiscalYearAction;
use App\Application\Finance\FiscalYear\Actions\ListFiscalYearAction;
use App\Application\Finance\FiscalYear\Actions\UpdateFiscalYearAction;
use App\Application\Finance\FiscalYear\DTOs\FiscalYearData;
use App\Infrastructure\Finance\FiscalYear\Models\FiscalYearModel;
use App\Presentation\Http\Requests\Finance\FiscalYear\StoreFiscalYearRequest;
use App\Presentation\Http\Requests\Finance\FiscalYear\UpdateFiscalYearRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\FiscalYearResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class FiscalYearController
{
    public function index(ListRequest $request, ListFiscalYearAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            FiscalYearResource::class,
        );
    }

    public function store(StoreFiscalYearRequest $request, CreateFiscalYearAction $action): JsonResponse
    {
        $entity = $action->handle(FiscalYearData::fromArray($request->validated()));

        return ApiResponse::success(new FiscalYearResource($entity), __(':name created.', ['name' => 'Fiscal Year']), 201);
    }

    public function show(FiscalYearModel $record, GetFiscalYearAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new FiscalYearResource($entity));
    }

    public function update(FiscalYearModel $record, UpdateFiscalYearRequest $request, UpdateFiscalYearAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), FiscalYearData::fromArray($request->validated()));

        return ApiResponse::success(new FiscalYearResource($entity), __(':name updated.', ['name' => 'Fiscal Year']));
    }

    public function destroy(FiscalYearModel $record, DeleteFiscalYearAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Fiscal Year']));
    }
}
