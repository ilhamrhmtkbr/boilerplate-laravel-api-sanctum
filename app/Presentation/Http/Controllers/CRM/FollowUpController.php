<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\CRM;

use App\Application\CRM\FollowUp\Actions\CreateFollowUpAction;
use App\Application\CRM\FollowUp\Actions\DeleteFollowUpAction;
use App\Application\CRM\FollowUp\Actions\GetFollowUpAction;
use App\Application\CRM\FollowUp\Actions\ListFollowUpAction;
use App\Application\CRM\FollowUp\Actions\UpdateFollowUpAction;
use App\Application\CRM\FollowUp\DTOs\FollowUpData;
use App\Infrastructure\CRM\FollowUp\Models\FollowUpModel;
use App\Presentation\Http\Requests\CRM\FollowUp\StoreFollowUpRequest;
use App\Presentation\Http\Requests\CRM\FollowUp\UpdateFollowUpRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\CRM\FollowUpResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class FollowUpController
{
    public function index(ListRequest $request, ListFollowUpAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            FollowUpResource::class,
        );
    }

    public function store(StoreFollowUpRequest $request, CreateFollowUpAction $action): JsonResponse
    {
        $entity = $action->handle(FollowUpData::fromArray($request->validated()));

        return ApiResponse::success(new FollowUpResource($entity), __(':name created.', ['name' => 'Follow Up']), 201);
    }

    public function show(FollowUpModel $record, GetFollowUpAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new FollowUpResource($entity));
    }

    public function update(FollowUpModel $record, UpdateFollowUpRequest $request, UpdateFollowUpAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), FollowUpData::fromArray($request->validated()));

        return ApiResponse::success(new FollowUpResource($entity), __(':name updated.', ['name' => 'Follow Up']));
    }

    public function destroy(FollowUpModel $record, DeleteFollowUpAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Follow Up']));
    }
}
