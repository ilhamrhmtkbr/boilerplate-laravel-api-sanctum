<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Application\Accounting\ChartOfAccount\Actions\CreateChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\DeleteChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\GetChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\ListChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\UpdateChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Commands\CreateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\DeleteChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\UpdateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountData;
use App\Application\Accounting\ChartOfAccount\Queries\GetChartOfAccountQuery;
use App\Application\Accounting\ChartOfAccount\Queries\ListChartOfAccountQuery;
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
            $action->handle(new ListChartOfAccountQuery($request->criteria())),
            ChartOfAccountResource::class,
        );
    }

    public function store(StoreChartOfAccountRequest $request, CreateChartOfAccountAction $action): JsonResponse
    {
        $entity = $action->handle(new CreateChartOfAccountCommand(
            ChartOfAccountData::fromArray($request->validated()),
        ));

        return ApiResponse::success(new ChartOfAccountResource($entity), 'Chart Of Account created.', 201);
    }

    public function show(ChartOfAccountModel $record, GetChartOfAccountAction $action): JsonResponse
    {
        $entity = $action->handle(new GetChartOfAccountQuery((int) $record->getKey()));

        return ApiResponse::success(new ChartOfAccountResource($entity));
    }

    public function update(ChartOfAccountModel $record, UpdateChartOfAccountRequest $request, UpdateChartOfAccountAction $action): JsonResponse
    {
        $entity = $action->handle(new UpdateChartOfAccountCommand(
            (int) $record->getKey(),
            ChartOfAccountData::fromArray($request->validated()),
        ));

        return ApiResponse::success(new ChartOfAccountResource($entity), 'Chart Of Account updated.');
    }

    public function destroy(ChartOfAccountModel $record, DeleteChartOfAccountAction $action): JsonResponse
    {
        $action->handle(new DeleteChartOfAccountCommand((int) $record->getKey()));

        return ApiResponse::success(message: 'Chart Of Account deleted.');
    }
}
