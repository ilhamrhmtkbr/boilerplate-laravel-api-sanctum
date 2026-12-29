<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Sales;

use App\Application\Sales\Customer\Actions\CreateCustomerAction;
use App\Application\Sales\Customer\Actions\DeleteCustomerAction;
use App\Application\Sales\Customer\Actions\GetCustomerAction;
use App\Application\Sales\Customer\Actions\ListCustomerAction;
use App\Application\Sales\Customer\Actions\UpdateCustomerAction;
use App\Application\Sales\Customer\DTOs\CustomerData;
use App\Infrastructure\Sales\Customer\Models\CustomerModel;
use App\Presentation\Http\Requests\Sales\Customer\StoreCustomerRequest;
use App\Presentation\Http\Requests\Sales\Customer\UpdateCustomerRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Sales\CustomerResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class CustomerController
{
    public function index(ListRequest $request, ListCustomerAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            CustomerResource::class,
        );
    }

    public function store(StoreCustomerRequest $request, CreateCustomerAction $action): JsonResponse
    {
        $entity = $action->handle(CustomerData::fromArray($request->validated()));

        return ApiResponse::success(new CustomerResource($entity), __(':name created.', ['name' => 'Customer']), 201);
    }

    public function show(CustomerModel $record, GetCustomerAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new CustomerResource($entity));
    }

    public function update(CustomerModel $record, UpdateCustomerRequest $request, UpdateCustomerAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), CustomerData::fromArray($request->validated()));

        return ApiResponse::success(new CustomerResource($entity), __(':name updated.', ['name' => 'Customer']));
    }

    public function destroy(CustomerModel $record, DeleteCustomerAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Customer']));
    }
}
