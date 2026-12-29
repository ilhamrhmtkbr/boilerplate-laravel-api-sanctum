<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Application\Accounting\GeneralLedger\Actions\CreateGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\Actions\DeleteGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\Actions\GetGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\Actions\ListGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\Actions\UpdateGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\DTOs\GeneralLedgerData;
use App\Infrastructure\Accounting\GeneralLedger\Models\GeneralLedgerModel;
use App\Presentation\Http\Requests\Accounting\GeneralLedger\StoreGeneralLedgerRequest;
use App\Presentation\Http\Requests\Accounting\GeneralLedger\UpdateGeneralLedgerRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Accounting\GeneralLedgerResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class GeneralLedgerController
{
    public function index(ListRequest $request, ListGeneralLedgerAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            GeneralLedgerResource::class,
        );
    }

    public function store(StoreGeneralLedgerRequest $request, CreateGeneralLedgerAction $action): JsonResponse
    {
        $entity = $action->handle(GeneralLedgerData::fromArray($request->validated()));

        return ApiResponse::success(new GeneralLedgerResource($entity), __(':name created.', ['name' => 'General Ledger']), 201);
    }

    public function show(GeneralLedgerModel $record, GetGeneralLedgerAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new GeneralLedgerResource($entity));
    }

    public function update(GeneralLedgerModel $record, UpdateGeneralLedgerRequest $request, UpdateGeneralLedgerAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), GeneralLedgerData::fromArray($request->validated()));

        return ApiResponse::success(new GeneralLedgerResource($entity), __(':name updated.', ['name' => 'General Ledger']));
    }

    public function destroy(GeneralLedgerModel $record, DeleteGeneralLedgerAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'General Ledger']));
    }
}
