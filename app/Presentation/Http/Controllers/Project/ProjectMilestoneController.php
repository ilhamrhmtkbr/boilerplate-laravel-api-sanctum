<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Application\Project\ProjectMilestone\Actions\CreateProjectMilestoneAction;
use App\Application\Project\ProjectMilestone\Actions\DeleteProjectMilestoneAction;
use App\Application\Project\ProjectMilestone\Actions\GetProjectMilestoneAction;
use App\Application\Project\ProjectMilestone\Actions\ListProjectMilestoneAction;
use App\Application\Project\ProjectMilestone\Actions\UpdateProjectMilestoneAction;
use App\Application\Project\ProjectMilestone\DTOs\ProjectMilestoneData;
use App\Infrastructure\Project\ProjectMilestone\Models\ProjectMilestoneModel;
use App\Presentation\Http\Requests\Project\ProjectMilestone\StoreProjectMilestoneRequest;
use App\Presentation\Http\Requests\Project\ProjectMilestone\UpdateProjectMilestoneRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Project\ProjectMilestoneResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ProjectMilestoneController
{
    public function index(ListRequest $request, ListProjectMilestoneAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ProjectMilestoneResource::class,
        );
    }

    public function store(StoreProjectMilestoneRequest $request, CreateProjectMilestoneAction $action): JsonResponse
    {
        $entity = $action->handle(ProjectMilestoneData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectMilestoneResource($entity), __(':name created.', ['name' => 'Project Milestone']), 201);
    }

    public function show(ProjectMilestoneModel $record, GetProjectMilestoneAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ProjectMilestoneResource($entity));
    }

    public function update(ProjectMilestoneModel $record, UpdateProjectMilestoneRequest $request, UpdateProjectMilestoneAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ProjectMilestoneData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectMilestoneResource($entity), __(':name updated.', ['name' => 'Project Milestone']));
    }

    public function destroy(ProjectMilestoneModel $record, DeleteProjectMilestoneAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Project Milestone']));
    }
}
