<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Application\CRM\Opportunity\Actions\CreateOpportunityAction;
use App\Application\CRM\Opportunity\Actions\DeleteOpportunityAction;
use App\Application\CRM\Opportunity\Actions\GetOpportunityAction;
use App\Application\CRM\Opportunity\Actions\ListOpportunityAction;
use App\Application\CRM\Opportunity\Actions\UpdateOpportunityAction;
use App\Application\CRM\Opportunity\DTOs\OpportunityData;
use App\Infrastructure\CRM\Opportunity\Models\OpportunityModel;
use App\Presentation\Http\Requests\CRM\Opportunity\StoreOpportunityRequest;
use App\Presentation\Http\Requests\CRM\Opportunity\UpdateOpportunityRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\CRM\OpportunityResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class OpportunityController
{
    public function index(ListRequest $request, ListOpportunityAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            OpportunityResource::class,
        );
    }

    public function store(StoreOpportunityRequest $request, CreateOpportunityAction $action): JsonResponse
    {
        $entity = $action->handle(OpportunityData::fromArray($request->validated()));

        return ApiResponse::success(new OpportunityResource($entity), __(':name created.', ['name' => 'Opportunity']), 201);
    }

    public function show(OpportunityModel $record, GetOpportunityAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new OpportunityResource($entity));
    }

    public function update(OpportunityModel $record, UpdateOpportunityRequest $request, UpdateOpportunityAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), OpportunityData::fromArray($request->validated()));

        return ApiResponse::success(new OpportunityResource($entity), __(':name updated.', ['name' => 'Opportunity']));
    }

    public function destroy(OpportunityModel $record, DeleteOpportunityAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Opportunity']));
    }
}
