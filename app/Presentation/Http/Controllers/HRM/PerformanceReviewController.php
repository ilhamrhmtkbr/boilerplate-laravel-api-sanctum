<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\HRM;

use App\Application\HRM\PerformanceReview\Actions\CreatePerformanceReviewAction;
use App\Application\HRM\PerformanceReview\Actions\DeletePerformanceReviewAction;
use App\Application\HRM\PerformanceReview\Actions\GetPerformanceReviewAction;
use App\Application\HRM\PerformanceReview\Actions\ListPerformanceReviewAction;
use App\Application\HRM\PerformanceReview\Actions\UpdatePerformanceReviewAction;
use App\Application\HRM\PerformanceReview\DTOs\PerformanceReviewData;
use App\Infrastructure\HRM\PerformanceReview\Models\PerformanceReviewModel;
use App\Presentation\Http\Requests\HRM\PerformanceReview\StorePerformanceReviewRequest;
use App\Presentation\Http\Requests\HRM\PerformanceReview\UpdatePerformanceReviewRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\HRM\PerformanceReviewResource;
use App\Presentation\Http\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class PerformanceReviewController
{
    public function index(ListRequest $request, ListPerformanceReviewAction $action): JsonResponse
    {
        return ApiResponse::paginated(
            $action->handle($request->criteria()),
            PerformanceReviewResource::class,
        );
    }

    public function store(StorePerformanceReviewRequest $request, CreatePerformanceReviewAction $action): JsonResponse
    {
        $entity = $action->handle(PerformanceReviewData::fromArray($request->validated()));

        return ApiResponse::success(new PerformanceReviewResource($entity), __(':name created.', ['name' => 'Performance Review']), 201);
    }

    public function show(PerformanceReviewModel $record, GetPerformanceReviewAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey());

        return ApiResponse::success(new PerformanceReviewResource($entity));
    }

    public function update(PerformanceReviewModel $record, UpdatePerformanceReviewRequest $request, UpdatePerformanceReviewAction $action): JsonResponse
    {
        $entity = $action->handle((int) $record->getKey(), PerformanceReviewData::fromArray($request->validated()));

        return ApiResponse::success(new PerformanceReviewResource($entity), __(':name updated.', ['name' => 'Performance Review']));
    }

    public function destroy(PerformanceReviewModel $record, DeletePerformanceReviewAction $action): JsonResponse
    {
        $action->handle((int) $record->getKey());

        return ApiResponse::success(message: __(':name deleted.', ['name' => 'Performance Review']));
    }
}
