<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Employee\Actions\CreateEmployeeAction;
use App\Application\HRM\Employee\Actions\DeleteEmployeeAction;
use App\Application\HRM\Employee\Actions\GetEmployeeAction;
use App\Application\HRM\Employee\Actions\ListEmployeeAction;
use App\Application\HRM\Employee\Actions\UpdateEmployeeAction;
use App\Application\HRM\Employee\DTOs\EmployeeData;
use App\Infrastructure\HRM\Employee\Models\EmployeeModel;
use App\Presentation\Http\Requests\HRM\Employee\StoreEmployeeRequest;
use App\Presentation\Http\Requests\HRM\Employee\UpdateEmployeeRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\EmployeeResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class EmployeeController
{
    public function index(ListRequest $request, ListEmployeeAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            EmployeeResource::class,
        );
    }

    public function store(StoreEmployeeRequest $request, CreateEmployeeAction $action): JsonResponse
    {
        $entity = $action->handle(EmployeeData::fromArray($request->validated()));

        return ApiResponse::success(new EmployeeResource($entity), __(':name created.', ['name' => 'Employee']), 201);
    }

    public function show(EmployeeModel $record, GetEmployeeAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new EmployeeResource($entity));
    }

    public function update(EmployeeModel $record, UpdateEmployeeRequest $request, UpdateEmployeeAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), EmployeeData::fromArray($request->validated()));

        return ApiResponse::success(new EmployeeResource($entity), __(':name updated.', ['name' => 'Employee']));
    }

    public function destroy(EmployeeModel $record, DeleteEmployeeAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Employee']));
    }
}
