<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Application\Project\ProjectMember\Actions\CreateProjectMemberAction;
use App\Application\Project\ProjectMember\Actions\DeleteProjectMemberAction;
use App\Application\Project\ProjectMember\Actions\GetProjectMemberAction;
use App\Application\Project\ProjectMember\Actions\ListProjectMemberAction;
use App\Application\Project\ProjectMember\Actions\UpdateProjectMemberAction;
use App\Application\Project\ProjectMember\DTOs\ProjectMemberData;
use App\Infrastructure\Project\ProjectMember\Models\ProjectMemberModel;
use App\Presentation\Http\Requests\Project\ProjectMember\StoreProjectMemberRequest;
use App\Presentation\Http\Requests\Project\ProjectMember\UpdateProjectMemberRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Project\ProjectMemberResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ProjectMemberController
{
    public function index(ListRequest $request, ListProjectMemberAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ProjectMemberResource::class,
        );
    }

    public function store(StoreProjectMemberRequest $request, CreateProjectMemberAction $action): JsonResponse
    {
        $entity = $action->handle(ProjectMemberData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectMemberResource($entity), __(':name created.', ['name' => 'Project Member']), 201);
    }

    public function show(ProjectMemberModel $record, GetProjectMemberAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ProjectMemberResource($entity));
    }

    public function update(ProjectMemberModel $record, UpdateProjectMemberRequest $request, UpdateProjectMemberAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ProjectMemberData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectMemberResource($entity), __(':name updated.', ['name' => 'Project Member']));
    }

    public function destroy(ProjectMemberModel $record, DeleteProjectMemberAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Project Member']));
    }
}
