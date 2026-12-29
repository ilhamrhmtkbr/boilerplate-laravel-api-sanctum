<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Application\Accounting\ChartOfAccount\Actions\CreateChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\DeleteChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\GetChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\ListChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\UpdateChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountData;
use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use App\Presentation\Http\Requests\Accounting\ChartOfAccount\StoreChartOfAccountRequest;
use App\Presentation\Http\Requests\Accounting\ChartOfAccount\UpdateChartOfAccountRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Accounting\ChartOfAccountResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ChartOfAccountController
{
    public function index(ListRequest $request, ListChartOfAccountAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ChartOfAccountResource::class,
        );
    }

    public function store(StoreChartOfAccountRequest $request, CreateChartOfAccountAction $action): JsonResponse
    {
        $entity = $action->handle(ChartOfAccountData::fromArray($request->validated()));

        return ApiResponse::success(new ChartOfAccountResource($entity), __(':name created.', ['name' => 'Chart Of Account']), 201);
    }

    public function show(ChartOfAccountModel $record, GetChartOfAccountAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ChartOfAccountResource($entity));
    }

    public function update(ChartOfAccountModel $record, UpdateChartOfAccountRequest $request, UpdateChartOfAccountAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ChartOfAccountData::fromArray($request->validated()));

        return ApiResponse::success(new ChartOfAccountResource($entity), __(':name updated.', ['name' => 'Chart Of Account']));
    }

    public function destroy(ChartOfAccountModel $record, DeleteChartOfAccountAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Chart Of Account']));
    }
}
