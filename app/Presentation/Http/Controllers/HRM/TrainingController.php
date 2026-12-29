<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Training\Actions\CreateTrainingAction;
use App\Application\HRM\Training\Actions\DeleteTrainingAction;
use App\Application\HRM\Training\Actions\GetTrainingAction;
use App\Application\HRM\Training\Actions\ListTrainingAction;
use App\Application\HRM\Training\Actions\UpdateTrainingAction;
use App\Application\HRM\Training\DTOs\TrainingData;
use App\Infrastructure\HRM\Training\Models\TrainingModel;
use App\Presentation\Http\Requests\HRM\Training\StoreTrainingRequest;
use App\Presentation\Http\Requests\HRM\Training\UpdateTrainingRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\TrainingResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class TrainingController
{
    public function index(ListRequest $request, ListTrainingAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            TrainingResource::class,
        );
    }

    public function store(StoreTrainingRequest $request, CreateTrainingAction $action): JsonResponse
    {
        $entity = $action->handle(TrainingData::fromArray($request->validated()));

        return ApiResponse::success(new TrainingResource($entity), __(':name created.', ['name' => 'Training']), 201);
    }

    public function show(TrainingModel $record, GetTrainingAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new TrainingResource($entity));
    }

    public function update(TrainingModel $record, UpdateTrainingRequest $request, UpdateTrainingAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), TrainingData::fromArray($request->validated()));

        return ApiResponse::success(new TrainingResource($entity), __(':name updated.', ['name' => 'Training']));
    }

    public function destroy(TrainingModel $record, DeleteTrainingAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Training']));
    }
}
