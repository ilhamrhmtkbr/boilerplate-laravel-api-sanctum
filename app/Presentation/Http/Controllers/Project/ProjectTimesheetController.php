<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Project;

use App\Application\Project\ProjectTimesheet\Actions\CreateProjectTimesheetAction;
use App\Application\Project\ProjectTimesheet\Actions\DeleteProjectTimesheetAction;
use App\Application\Project\ProjectTimesheet\Actions\GetProjectTimesheetAction;
use App\Application\Project\ProjectTimesheet\Actions\ListProjectTimesheetAction;
use App\Application\Project\ProjectTimesheet\Actions\UpdateProjectTimesheetAction;
use App\Application\Project\ProjectTimesheet\DTOs\ProjectTimesheetData;
use App\Infrastructure\Project\ProjectTimesheet\Models\ProjectTimesheetModel;
use App\Presentation\Http\Requests\Project\ProjectTimesheet\StoreProjectTimesheetRequest;
use App\Presentation\Http\Requests\Project\ProjectTimesheet\UpdateProjectTimesheetRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Project\ProjectTimesheetResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ProjectTimesheetController
{
    public function index(ListRequest $request, ListProjectTimesheetAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ProjectTimesheetResource::class,
        );
    }

    public function store(StoreProjectTimesheetRequest $request, CreateProjectTimesheetAction $action): JsonResponse
    {
        $entity = $action->handle(ProjectTimesheetData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectTimesheetResource($entity), __(':name created.', ['name' => 'Project Timesheet']), 201);
    }

    public function show(ProjectTimesheetModel $record, GetProjectTimesheetAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ProjectTimesheetResource($entity));
    }

    public function update(ProjectTimesheetModel $record, UpdateProjectTimesheetRequest $request, UpdateProjectTimesheetAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ProjectTimesheetData::fromArray($request->validated()));

        return ApiResponse::success(new ProjectTimesheetResource($entity), __(':name updated.', ['name' => 'Project Timesheet']));
    }

    public function destroy(ProjectTimesheetModel $record, DeleteProjectTimesheetAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Project Timesheet']));
    }
}
