<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Payroll\Actions\CreatePayrollAction;
use App\Application\HRM\Payroll\Actions\DeletePayrollAction;
use App\Application\HRM\Payroll\Actions\GetPayrollAction;
use App\Application\HRM\Payroll\Actions\ListPayrollAction;
use App\Application\HRM\Payroll\Actions\UpdatePayrollAction;
use App\Application\HRM\Payroll\DTOs\PayrollData;
use App\Infrastructure\HRM\Payroll\Models\PayrollModel;
use App\Presentation\Http\Requests\HRM\Payroll\StorePayrollRequest;
use App\Presentation\Http\Requests\HRM\Payroll\UpdatePayrollRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\PayrollResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PayrollController
{
    public function index(ListRequest $request, ListPayrollAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PayrollResource::class,
        );
    }

    public function store(StorePayrollRequest $request, CreatePayrollAction $action): JsonResponse
    {
        $entity = $action->handle(PayrollData::fromArray($request->validated()));

        return ApiResponse::success(new PayrollResource($entity), __(':name created.', ['name' => 'Payroll']), 201);
    }

    public function show(PayrollModel $record, GetPayrollAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PayrollResource($entity));
    }

    public function update(PayrollModel $record, UpdatePayrollRequest $request, UpdatePayrollAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PayrollData::fromArray($request->validated()));

        return ApiResponse::success(new PayrollResource($entity), __(':name updated.', ['name' => 'Payroll']));
    }

    public function destroy(PayrollModel $record, DeletePayrollAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Payroll']));
    }
}
