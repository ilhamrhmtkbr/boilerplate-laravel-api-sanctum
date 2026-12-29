<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Application\Project\ProjectTask\Actions\CreateProjectTaskAction;
use App\Application\Project\ProjectTask\Actions\DeleteProjectTaskAction;
use App\Application\Project\ProjectTask\Actions\GetProjectTaskAction;
use App\Application\Project\ProjectTask\Actions\ListProjectTaskAction;
use App\Application\Project\ProjectTask\Actions\UpdateProjectTaskAction;
use App\Application\Project\ProjectTask\DTOs\ProjectTaskData;
use App\Infrastructure\Project\ProjectTask\Models\ProjectTaskModel;
use App\Presentation\Http\Requests\Project\ProjectTask\StoreProjectTaskRequest;
use App\Presentation\Http\Requests\Project\ProjectTask\UpdateProjectTaskRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Project\ProjectTaskResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ProjectTaskController
{
    public function index(ListRequest $request, ListProjectTaskAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ProjectTaskResource::class,
        );
    }

    public function store(StoreProjectTaskRequest $request, CreateProjectTaskAction $action): JsonResponse
    {
        $entity = $action->handle(ProjectTaskData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectTaskResource($entity), __(':name created.', ['name' => 'Project Task']), 201);
    }

    public function show(ProjectTaskModel $record, GetProjectTaskAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ProjectTaskResource($entity));
    }

    public function update(ProjectTaskModel $record, UpdateProjectTaskRequest $request, UpdateProjectTaskAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ProjectTaskData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectTaskResource($entity), __(':name updated.', ['name' => 'Project Task']));
    }

    public function destroy(ProjectTaskModel $record, DeleteProjectTaskAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Project Task']));
    }
}
