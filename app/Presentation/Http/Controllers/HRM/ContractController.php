<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Contract\Actions\CreateContractAction;
use App\Application\HRM\Contract\Actions\DeleteContractAction;
use App\Application\HRM\Contract\Actions\GetContractAction;
use App\Application\HRM\Contract\Actions\ListContractAction;
use App\Application\HRM\Contract\Actions\UpdateContractAction;
use App\Application\HRM\Contract\DTOs\ContractData;
use App\Infrastructure\HRM\Contract\Models\ContractModel;
use App\Presentation\Http\Requests\HRM\Contract\StoreContractRequest;
use App\Presentation\Http\Requests\HRM\Contract\UpdateContractRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\ContractResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ContractController
{
    public function index(ListRequest $request, ListContractAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            ContractResource::class,
        );
    }

    public function store(StoreContractRequest $request, CreateContractAction $action): JsonResponse
    {
        $entity = $action->handle(ContractData::fromArray($request->validated()));

        return ApiResponse::success(new ContractResource($entity), __(':name created.', ['name' => 'Contract']), 201);
    }

    public function show(ContractModel $record, GetContractAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new ContractResource($entity));
    }

    public function update(ContractModel $record, UpdateContractRequest $request, UpdateContractAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), ContractData::fromArray($request->validated()));

        return ApiResponse::success(new ContractResource($entity), __(':name updated.', ['name' => 'Contract']));
    }

    public function destroy(ContractModel $record, DeleteContractAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Contract']));
    }
}
