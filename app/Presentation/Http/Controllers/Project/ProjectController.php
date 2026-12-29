<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Application\Project\Project\Actions\CreateProjectAction;
use App\Application\Project\Project\Actions\DeleteProjectAction;
use App\Application\Project\Project\Actions\GetProjectAction;
use App\Application\Project\Project\Actions\ListProjectAction;
use App\Application\Project\Project\Actions\UpdateProjectAction;
use App\Application\Project\Project\DTOs\ProjectData;
use App\Infrastructure\Project\Project\Models\ProjectModel;
use App\Presentation\Http\Requests\Project\Project\StoreProjectRequest;
use App\Presentation\Http\Requests\Project\Project\UpdateProjectRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Project\ProjectResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ProjectController
{
    public function index(ListRequest $request, ListProjectAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ProjectResource::class,
        );
    }

    public function store(StoreProjectRequest $request, CreateProjectAction $action): JsonResponse
    {
        $entity = $action->handle(ProjectData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectResource($entity), __(':name created.', ['name' => 'Project']), 201);
    }

    public function show(ProjectModel $record, GetProjectAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ProjectResource($entity));
    }

    public function update(ProjectModel $record, UpdateProjectRequest $request, UpdateProjectAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ProjectData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectResource($entity), __(':name updated.', ['name' => 'Project']));
    }

    public function destroy(ProjectModel $record, DeleteProjectAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Project']));
    }
}
