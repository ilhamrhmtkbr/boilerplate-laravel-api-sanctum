<?php

declare(strict_types=1);

namespace App\Application\HRM\PerformanceReview\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface PerformanceReviewQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\PerformanceReview\Entities\PerformanceReview> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
