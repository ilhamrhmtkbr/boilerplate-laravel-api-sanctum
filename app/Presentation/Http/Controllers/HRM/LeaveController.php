<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Leave\Actions\CreateLeaveAction;
use App\Application\HRM\Leave\Actions\DeleteLeaveAction;
use App\Application\HRM\Leave\Actions\GetLeaveAction;
use App\Application\HRM\Leave\Actions\ListLeaveAction;
use App\Application\HRM\Leave\Actions\UpdateLeaveAction;
use App\Application\HRM\Leave\DTOs\LeaveData;
use App\Infrastructure\HRM\Leave\Models\LeaveModel;
use App\Presentation\Http\Requests\HRM\Leave\StoreLeaveRequest;
use App\Presentation\Http\Requests\HRM\Leave\UpdateLeaveRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\LeaveResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class LeaveController
{
    public function index(ListRequest $request, ListLeaveAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            LeaveResource::class,
        );
    }

    public function store(StoreLeaveRequest $request, CreateLeaveAction $action): JsonResponse
    {
        $entity = $action->handle(LeaveData::fromArray($request->validated()));

        return ApiResponse::success(new LeaveResource($entity), __(':name created.', ['name' => 'Leave']), 201);
    }

    public function show(LeaveModel $record, GetLeaveAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new LeaveResource($entity));
    }

    public function update(LeaveModel $record, UpdateLeaveRequest $request, UpdateLeaveAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), LeaveData::fromArray($request->validated()));

        return ApiResponse::success(new LeaveResource($entity), __(':name updated.', ['name' => 'Leave']));
    }

    public function destroy(LeaveModel $record, DeleteLeaveAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Leave']));
    }
}
