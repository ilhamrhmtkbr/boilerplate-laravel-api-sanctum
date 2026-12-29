<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Application\CRM\Campaign\Actions\CreateCampaignAction;
use App\Application\CRM\Campaign\Actions\DeleteCampaignAction;
use App\Application\CRM\Campaign\Actions\GetCampaignAction;
use App\Application\CRM\Campaign\Actions\ListCampaignAction;
use App\Application\CRM\Campaign\Actions\UpdateCampaignAction;
use App\Application\CRM\Campaign\DTOs\CampaignData;
use App\Infrastructure\CRM\Campaign\Models\CampaignModel;
use App\Presentation\Http\Requests\CRM\Campaign\StoreCampaignRequest;
use App\Presentation\Http\Requests\CRM\Campaign\UpdateCampaignRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\CRM\CampaignResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class CampaignController
{
    public function index(ListRequest $request, ListCampaignAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            CampaignResource::class,
        );
    }

    public function store(StoreCampaignRequest $request, CreateCampaignAction $action): JsonResponse
    {
        $entity = $action->handle(CampaignData::fromArray($request->validated()));

        return ApiResponse::success(new CampaignResource($entity), __(':name created.', ['name' => 'Campaign']), 201);
    }

    public function show(CampaignModel $record, GetCampaignAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new CampaignResource($entity));
    }

    public function update(CampaignModel $record, UpdateCampaignRequest $request, UpdateCampaignAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), CampaignData::fromArray($request->validated()));

        return ApiResponse::success(new CampaignResource($entity), __(':name updated.', ['name' => 'Campaign']));
    }

    public function destroy(CampaignModel $record, DeleteCampaignAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Campaign']));
    }
}
