<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Application\Accounting\TrialBalance\Actions\CreateTrialBalanceAction;
use App\Application\Accounting\TrialBalance\Actions\DeleteTrialBalanceAction;
use App\Application\Accounting\TrialBalance\Actions\GetTrialBalanceAction;
use App\Application\Accounting\TrialBalance\Actions\ListTrialBalanceAction;
use App\Application\Accounting\TrialBalance\Actions\UpdateTrialBalanceAction;
use App\Application\Accounting\TrialBalance\DTOs\TrialBalanceData;
use App\Infrastructure\Accounting\TrialBalance\Models\TrialBalanceModel;
use App\Presentation\Http\Requests\Accounting\TrialBalance\StoreTrialBalanceRequest;
use App\Presentation\Http\Requests\Accounting\TrialBalance\UpdateTrialBalanceRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Accounting\TrialBalanceResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class TrialBalanceController
{
    public function index(ListRequest $request, ListTrialBalanceAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            TrialBalanceResource::class,
        );
    }

    public function store(StoreTrialBalanceRequest $request, CreateTrialBalanceAction $action): JsonResponse
    {
        $entity = $action->handle(TrialBalanceData::fromArray($request->validated()));

        return ApiResponse::success(new TrialBalanceResource($entity), __(':name created.', ['name' => 'Trial Balance']), 201);
    }

    public function show(TrialBalanceModel $record, GetTrialBalanceAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new TrialBalanceResource($entity));
    }

    public function update(TrialBalanceModel $record, UpdateTrialBalanceRequest $request, UpdateTrialBalanceAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), TrialBalanceData::fromArray($request->validated()));

        return ApiResponse::success(new TrialBalanceResource($entity), __(':name updated.', ['name' => 'Trial Balance']));
    }

    public function destroy(TrialBalanceModel $record, DeleteTrialBalanceAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Trial Balance']));
    }
}
