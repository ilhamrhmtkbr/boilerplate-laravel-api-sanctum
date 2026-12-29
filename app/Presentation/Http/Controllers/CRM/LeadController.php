<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Application\CRM\Lead\Actions\CreateLeadAction;
use App\Application\CRM\Lead\Actions\DeleteLeadAction;
use App\Application\CRM\Lead\Actions\GetLeadAction;
use App\Application\CRM\Lead\Actions\ListLeadAction;
use App\Application\CRM\Lead\Actions\UpdateLeadAction;
use App\Application\CRM\Lead\DTOs\LeadData;
use App\Infrastructure\CRM\Lead\Models\LeadModel;
use App\Presentation\Http\Requests\CRM\Lead\StoreLeadRequest;
use App\Presentation\Http\Requests\CRM\Lead\UpdateLeadRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\CRM\LeadResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class LeadController
{
    public function index(ListRequest $request, ListLeadAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            LeadResource::class,
        );
    }

    public function store(StoreLeadRequest $request, CreateLeadAction $action): JsonResponse
    {
        $entity = $action->handle(LeadData::fromArray($request->validated()));

        return ApiResponse::success(new LeadResource($entity), __(':name created.', ['name' => 'Lead']), 201);
    }

    public function show(LeadModel $record, GetLeadAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new LeadResource($entity));
    }

    public function update(LeadModel $record, UpdateLeadRequest $request, UpdateLeadAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), LeadData::fromArray($request->validated()));

        return ApiResponse::success(new LeadResource($entity), __(':name updated.', ['name' => 'Lead']));
    }

    public function destroy(LeadModel $record, DeleteLeadAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Lead']));
    }
}
