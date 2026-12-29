<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\Recruitment\Actions\CreateRecruitmentAction;
use App\Application\HRM\Recruitment\Actions\DeleteRecruitmentAction;
use App\Application\HRM\Recruitment\Actions\GetRecruitmentAction;
use App\Application\HRM\Recruitment\Actions\ListRecruitmentAction;
use App\Application\HRM\Recruitment\Actions\UpdateRecruitmentAction;
use App\Application\HRM\Recruitment\DTOs\RecruitmentData;
use App\Infrastructure\HRM\Recruitment\Models\RecruitmentModel;
use App\Presentation\Http\Requests\HRM\Recruitment\StoreRecruitmentRequest;
use App\Presentation\Http\Requests\HRM\Recruitment\UpdateRecruitmentRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\RecruitmentResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class RecruitmentController
{
    public function index(ListRequest $request, ListRecruitmentAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            RecruitmentResource::class,
        );
    }

    public function store(StoreRecruitmentRequest $request, CreateRecruitmentAction $action): JsonResponse
    {
        $entity = $action->handle(RecruitmentData::fromArray($request->validated()));

        return ApiResponse::success(new RecruitmentResource($entity), __(':name created.', ['name' => 'Recruitment']), 201);
    }

    public function show(RecruitmentModel $record, GetRecruitmentAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new RecruitmentResource($entity));
    }

    public function update(RecruitmentModel $record, UpdateRecruitmentRequest $request, UpdateRecruitmentAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), RecruitmentData::fromArray($request->validated()));

        return ApiResponse::success(new RecruitmentResource($entity), __(':name updated.', ['name' => 'Recruitment']));
    }

    public function destroy(RecruitmentModel $record, DeleteRecruitmentAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Recruitment']));
    }
}
