<?php

declare(strict_types=1);

namespace App\Application\HRM\PerformanceReview\Actions;

use App\Application\HRM\PerformanceReview\Contracts\PerformanceReviewQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPerformanceReviewAction
{
    public function __construct(
        private readonly PerformanceReviewQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\PerformanceReview\Entities\PerformanceReview> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
