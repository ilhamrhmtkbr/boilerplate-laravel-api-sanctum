<?php

declare(strict_types=1);

namespace App\Application\HRM\PerformanceReview\Actions;

use App\Domain\HRM\PerformanceReview\Repositories\PerformanceReviewRepositoryInterface;
use App\Domain\HRM\PerformanceReview\Services\PerformanceReviewDomainService;

class DeletePerformanceReviewAction
{
    public function __construct(
        private readonly PerformanceReviewRepositoryInterface $repository,
        private readonly PerformanceReviewDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
