<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Procurement;

use App\Application\Procurement\Vendor\Actions\CreateVendorAction;
use App\Application\Procurement\Vendor\Actions\DeleteVendorAction;
use App\Application\Procurement\Vendor\Actions\GetVendorAction;
use App\Application\Procurement\Vendor\Actions\ListVendorAction;
use App\Application\Procurement\Vendor\Actions\UpdateVendorAction;
use App\Application\Procurement\Vendor\DTOs\VendorData;
use App\Infrastructure\Procurement\Vendor\Models\VendorModel;
use App\Presentation\Http\Requests\Procurement\Vendor\StoreVendorRequest;
use App\Presentation\Http\Requests\Procurement\Vendor\UpdateVendorRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Procurement\VendorResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class VendorController
{
    public function index(ListRequest $request, ListVendorAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            VendorResource::class,
        );
    }

    public function store(StoreVendorRequest $request, CreateVendorAction $action): JsonResponse
    {
        $entity = $action->handle(VendorData::fromArray($request->validated()));

        return ApiResponse::success(new VendorResource($entity), __(':name created.', ['name' => 'Vendor']), 201);
    }

    public function show(VendorModel $record, GetVendorAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new VendorResource($entity));
    }

    public function update(VendorModel $record, UpdateVendorRequest $request, UpdateVendorAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), VendorData::fromArray($request->validated()));

        return ApiResponse::success(new VendorResource($entity), __(':name updated.', ['name' => 'Vendor']));
    }

    public function destroy(VendorModel $record, DeleteVendorAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Vendor']));
    }
}
