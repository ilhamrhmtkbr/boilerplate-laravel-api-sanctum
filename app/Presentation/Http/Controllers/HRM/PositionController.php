<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Position\Actions\CreatePositionAction;
use App\Application\HRM\Position\Actions\DeletePositionAction;
use App\Application\HRM\Position\Actions\GetPositionAction;
use App\Application\HRM\Position\Actions\ListPositionAction;
use App\Application\HRM\Position\Actions\UpdatePositionAction;
use App\Application\HRM\Position\DTOs\PositionData;
use App\Infrastructure\HRM\Position\Models\PositionModel;
use App\Presentation\Http\Requests\HRM\Position\StorePositionRequest;
use App\Presentation\Http\Requests\HRM\Position\UpdatePositionRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\PositionResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PositionController
{
    public function index(ListRequest $request, ListPositionAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PositionResource::class,
        );
    }

    public function store(StorePositionRequest $request, CreatePositionAction $action): JsonResponse
    {
        $entity = $action->handle(PositionData::fromArray($request->validated()));

        return ApiResponse::success(new PositionResource($entity), __(':name created.', ['name' => 'Position']), 201);
    }

    public function show(PositionModel $record, GetPositionAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PositionResource($entity));
    }

    public function update(PositionModel $record, UpdatePositionRequest $request, UpdatePositionAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PositionData::fromArray($request->validated()));

        return ApiResponse::success(new PositionResource($entity), __(':name updated.', ['name' => 'Position']));
    }

    public function destroy(PositionModel $record, DeletePositionAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Position']));
    }
}
