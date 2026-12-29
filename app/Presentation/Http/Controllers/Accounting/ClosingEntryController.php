<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Application\Accounting\ClosingEntry\Actions\CreateClosingEntryAction;
use App\Application\Accounting\ClosingEntry\Actions\DeleteClosingEntryAction;
use App\Application\Accounting\ClosingEntry\Actions\GetClosingEntryAction;
use App\Application\Accounting\ClosingEntry\Actions\ListClosingEntryAction;
use App\Application\Accounting\ClosingEntry\Actions\UpdateClosingEntryAction;
use App\Application\Accounting\ClosingEntry\DTOs\ClosingEntryData;
use App\Infrastructure\Accounting\ClosingEntry\Models\ClosingEntryModel;
use App\Presentation\Http\Requests\Accounting\ClosingEntry\StoreClosingEntryRequest;
use App\Presentation\Http\Requests\Accounting\ClosingEntry\UpdateClosingEntryRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Accounting\ClosingEntryResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ClosingEntryController
{
    public function index(ListRequest $request, ListClosingEntryAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ClosingEntryResource::class,
        );
    }

    public function store(StoreClosingEntryRequest $request, CreateClosingEntryAction $action): JsonResponse
    {
        $entity = $action->handle(ClosingEntryData::fromArray($request->validated()));

        return ApiResponse::success(new ClosingEntryResource($entity), __(':name created.', ['name' => 'Closing Entry']), 201);
    }

    public function show(ClosingEntryModel $record, GetClosingEntryAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ClosingEntryResource($entity));
    }

    public function update(ClosingEntryModel $record, UpdateClosingEntryRequest $request, UpdateClosingEntryAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ClosingEntryData::fromArray($request->validated()));

        return ApiResponse::success(new ClosingEntryResource($entity), __(':name updated.', ['name' => 'Closing Entry']));
    }

    public function destroy(ClosingEntryModel $record, DeleteClosingEntryAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Closing Entry']));
    }
}
