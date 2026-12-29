<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Payslip\Actions\CreatePayslipAction;
use App\Application\HRM\Payslip\Actions\DeletePayslipAction;
use App\Application\HRM\Payslip\Actions\GetPayslipAction;
use App\Application\HRM\Payslip\Actions\ListPayslipAction;
use App\Application\HRM\Payslip\Actions\UpdatePayslipAction;
use App\Application\HRM\Payslip\DTOs\PayslipData;
use App\Infrastructure\HRM\Payslip\Models\PayslipModel;
use App\Presentation\Http\Requests\HRM\Payslip\StorePayslipRequest;
use App\Presentation\Http\Requests\HRM\Payslip\UpdatePayslipRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\PayslipResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PayslipController
{
    public function index(ListRequest $request, ListPayslipAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PayslipResource::class,
        );
    }

    public function store(StorePayslipRequest $request, CreatePayslipAction $action): JsonResponse
    {
        $entity = $action->handle(PayslipData::fromArray($request->validated()));

        return ApiResponse::success(new PayslipResource($entity), __(':name created.', ['name' => 'Payslip']), 201);
    }

    public function show(PayslipModel $record, GetPayslipAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PayslipResource($entity));
    }

    public function update(PayslipModel $record, UpdatePayslipRequest $request, UpdatePayslipAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PayslipData::fromArray($request->validated()));

        return ApiResponse::success(new PayslipResource($entity), __(':name updated.', ['name' => 'Payslip']));
    }

    public function destroy(PayslipModel $record, DeletePayslipAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Payslip']));
    }
}
