<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Attendance\Actions\CreateAttendanceAction;
use App\Application\HRM\Attendance\Actions\DeleteAttendanceAction;
use App\Application\HRM\Attendance\Actions\GetAttendanceAction;
use App\Application\HRM\Attendance\Actions\ListAttendanceAction;
use App\Application\HRM\Attendance\Actions\UpdateAttendanceAction;
use App\Application\HRM\Attendance\DTOs\AttendanceData;
use App\Infrastructure\HRM\Attendance\Models\AttendanceModel;
use App\Presentation\Http\Requests\HRM\Attendance\StoreAttendanceRequest;
use App\Presentation\Http\Requests\HRM\Attendance\UpdateAttendanceRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\AttendanceResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class AttendanceController
{
    public function index(ListRequest $request, ListAttendanceAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            AttendanceResource::class,
        );
    }

    public function store(StoreAttendanceRequest $request, CreateAttendanceAction $action): JsonResponse
    {
        $entity = $action->handle(AttendanceData::fromArray($request->validated()));

        return ApiResponse::success(new AttendanceResource($entity), __(':name created.', ['name' => 'Attendance']), 201);
    }

    public function show(AttendanceModel $record, GetAttendanceAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new AttendanceResource($entity));
    }

    public function update(AttendanceModel $record, UpdateAttendanceRequest $request, UpdateAttendanceAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), AttendanceData::fromArray($request->validated()));

        return ApiResponse::success(new AttendanceResource($entity), __(':name updated.', ['name' => 'Attendance']));
    }

    public function destroy(AttendanceModel $record, DeleteAttendanceAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Attendance']));
    }
}
