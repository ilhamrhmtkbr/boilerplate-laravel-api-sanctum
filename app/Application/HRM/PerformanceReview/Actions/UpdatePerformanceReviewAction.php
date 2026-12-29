<?php

declare(strict_types=1);

namespace App\Application\HRM\PerformanceReview\Actions;

use App\Application\HRM\PerformanceReview\DTOs\PerformanceReviewData;
use App\Domain\HRM\PerformanceReview\Entities\PerformanceReview;
use App\Domain\HRM\PerformanceReview\Repositories\PerformanceReviewRepositoryInterface;
use App\Domain\HRM\PerformanceReview\Services\PerformanceReviewDomainService;

class UpdatePerformanceReviewAction
{
    public function __construct(
        private readonly PerformanceReviewRepositoryInterface $repository,
        private readonly PerformanceReviewDomainService $service,
    ) {}

    public function handle(int $id, PerformanceReviewData $data): PerformanceReview
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
