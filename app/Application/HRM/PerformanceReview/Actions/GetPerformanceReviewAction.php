<?php

declare(strict_types=1);

namespace App\Application\HRM\PerformanceReview\Actions;

use App\Domain\HRM\PerformanceReview\Entities\PerformanceReview;
use App\Domain\HRM\PerformanceReview\Repositories\PerformanceReviewRepositoryInterface;

class GetPerformanceReviewAction
{
    public function __construct(
        private readonly PerformanceReviewRepositoryInterface $repository,
    ) {}

    public function handle(int $id): PerformanceReview
    {
        return $this->repository->findOrFail($id);
    }
}
