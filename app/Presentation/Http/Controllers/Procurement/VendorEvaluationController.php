<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Application\Procurement\VendorEvaluation\Actions\CreateVendorEvaluationAction;
use App\Application\Procurement\VendorEvaluation\Actions\DeleteVendorEvaluationAction;
use App\Application\Procurement\VendorEvaluation\Actions\GetVendorEvaluationAction;
use App\Application\Procurement\VendorEvaluation\Actions\ListVendorEvaluationAction;
use App\Application\Procurement\VendorEvaluation\Actions\UpdateVendorEvaluationAction;
use App\Application\Procurement\VendorEvaluation\DTOs\VendorEvaluationData;
use App\Infrastructure\Procurement\VendorEvaluation\Models\VendorEvaluationModel;
use App\Presentation\Http\Requests\Procurement\VendorEvaluation\StoreVendorEvaluationRequest;
use App\Presentation\Http\Requests\Procurement\VendorEvaluation\UpdateVendorEvaluationRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Procurement\VendorEvaluationResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class VendorEvaluationController
{
    public function index(ListRequest $request, ListVendorEvaluationAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            VendorEvaluationResource::class,
        );
    }

    public function store(StoreVendorEvaluationRequest $request, CreateVendorEvaluationAction $action): JsonResponse
    {
        $entity = $action->handle(VendorEvaluationData::fromArray($request->validated()));

        return ApiResponse::success(new VendorEvaluationResource($entity), __(':name created.', ['name' => 'Vendor Evaluation']), 201);
    }

    public function show(VendorEvaluationModel $record, GetVendorEvaluationAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new VendorEvaluationResource($entity));
    }

    public function update(VendorEvaluationModel $record, UpdateVendorEvaluationRequest $request, UpdateVendorEvaluationAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), VendorEvaluationData::fromArray($request->validated()));

        return ApiResponse::success(new VendorEvaluationResource($entity), __(':name updated.', ['name' => 'Vendor Evaluation']));
    }

    public function destroy(VendorEvaluationModel $record, DeleteVendorEvaluationAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Vendor Evaluation']));
    }
}
