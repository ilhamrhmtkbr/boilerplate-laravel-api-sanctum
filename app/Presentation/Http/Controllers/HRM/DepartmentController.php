<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Department\Actions\CreateDepartmentAction;
use App\Application\HRM\Department\Actions\DeleteDepartmentAction;
use App\Application\HRM\Department\Actions\GetDepartmentAction;
use App\Application\HRM\Department\Actions\ListDepartmentAction;
use App\Application\HRM\Department\Actions\UpdateDepartmentAction;
use App\Application\HRM\Department\DTOs\DepartmentData;
use App\Infrastructure\HRM\Department\Models\DepartmentModel;
use App\Presentation\Http\Requests\HRM\Department\StoreDepartmentRequest;
use App\Presentation\Http\Requests\HRM\Department\UpdateDepartmentRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\DepartmentResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class DepartmentController
{
    public function index(ListRequest $request, ListDepartmentAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            DepartmentResource::class,
        );
    }

    public function store(StoreDepartmentRequest $request, CreateDepartmentAction $action): JsonResponse
    {
        $entity = $action->handle(DepartmentData::fromArray($request->validated()));

        return ApiResponse::success(new DepartmentResource($entity), __(':name created.', ['name' => 'Department']), 201);
    }

    public function show(DepartmentModel $record, GetDepartmentAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new DepartmentResource($entity));
    }

    public function update(DepartmentModel $record, UpdateDepartmentRequest $request, UpdateDepartmentAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), DepartmentData::fromArray($request->validated()));

        return ApiResponse::success(new DepartmentResource($entity), __(':name updated.', ['name' => 'Department']));
    }

    public function destroy(DepartmentModel $record, DeleteDepartmentAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Department']));
    }
}
