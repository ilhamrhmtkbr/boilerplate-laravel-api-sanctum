<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Finance;

use App\Application\Finance\JournalEntry\Actions\CreateJournalEntryAction;
use App\Application\Finance\JournalEntry\Actions\DeleteJournalEntryAction;
use App\Application\Finance\JournalEntry\Actions\GetJournalEntryAction;
use App\Application\Finance\JournalEntry\Actions\ListJournalEntryAction;
use App\Application\Finance\JournalEntry\Actions\UpdateJournalEntryAction;
use App\Application\Finance\JournalEntry\DTOs\JournalEntryData;
use App\Infrastructure\Finance\JournalEntry\Models\JournalEntryModel;
use App\Presentation\Http\Requests\Finance\JournalEntry\StoreJournalEntryRequest;
use App\Presentation\Http\Requests\Finance\JournalEntry\UpdateJournalEntryRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Finance\JournalEntryResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class JournalEntryController
{
    public function index(ListRequest $request, ListJournalEntryAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            JournalEntryResource::class,
        );
    }

    public function store(StoreJournalEntryRequest $request, CreateJournalEntryAction $action): JsonResponse
    {
        $entity = $action->handle(JournalEntryData::fromArray($request->validated()));

        return ApiResponse::success(new JournalEntryResource($entity), __(':name created.', ['name' => 'Journal Entry']), 201);
    }

    public function show(JournalEntryModel $record, GetJournalEntryAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new JournalEntryResource($entity));
    }

    public function update(JournalEntryModel $record, UpdateJournalEntryRequest $request, UpdateJournalEntryAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), JournalEntryData::fromArray($request->validated()));

        return ApiResponse::success(new JournalEntryResource($entity), __(':name updated.', ['name' => 'Journal Entry']));
    }

    public function destroy(JournalEntryModel $record, DeleteJournalEntryAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Journal Entry']));
    }
}
