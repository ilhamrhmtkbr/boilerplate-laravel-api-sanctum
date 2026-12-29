<?php

declare(strict_types=1);

namespace App\Domain\HRM\PerformanceReview\Repositories;

use App\Domain\HRM\PerformanceReview\Entities\PerformanceReview;
use App\Domain\HRM\PerformanceReview\Exceptions\PerformanceReviewNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PerformanceReviewRepositoryInterface
{
    public function findById(int $id): ?PerformanceReview;

    /** @throws PerformanceReviewNotFoundException */
    public function findOrFail(int $id): PerformanceReview;

    public function save(PerformanceReview $entity): PerformanceReview;

    public function delete(PerformanceReview $entity): void;
}
