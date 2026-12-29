<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Application\CRM\Activity\Actions\CreateActivityAction;
use App\Application\CRM\Activity\Actions\DeleteActivityAction;
use App\Application\CRM\Activity\Actions\GetActivityAction;
use App\Application\CRM\Activity\Actions\ListActivityAction;
use App\Application\CRM\Activity\Actions\UpdateActivityAction;
use App\Application\CRM\Activity\DTOs\ActivityData;
use App\Infrastructure\CRM\Activity\Models\ActivityModel;
use App\Presentation\Http\Requests\CRM\Activity\StoreActivityRequest;
use App\Presentation\Http\Requests\CRM\Activity\UpdateActivityRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\CRM\ActivityResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ActivityController
{
    public function index(ListRequest $request, ListActivityAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ActivityResource::class,
        );
    }

    public function store(StoreActivityRequest $request, CreateActivityAction $action): JsonResponse
    {
        $entity = $action->handle(ActivityData::fromArray($request->validated()));

        return ApiResponse::success(new ActivityResource($entity), __(':name created.', ['name' => 'Activity']), 201);
    }

    public function show(ActivityModel $record, GetActivityAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ActivityResource($entity));
    }

    public function update(ActivityModel $record, UpdateActivityRequest $request, UpdateActivityAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ActivityData::fromArray($request->validated()));

        return ApiResponse::success(new ActivityResource($entity), __(':name updated.', ['name' => 'Activity']));
    }

    public function destroy(ActivityModel $record, DeleteActivityAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Activity']));
    }
}
