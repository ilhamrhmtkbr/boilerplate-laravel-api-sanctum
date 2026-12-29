<?php

declare(strict_types=1);

namespace App\Domain\HRM\PerformanceReview\Services;

use App\Domain\HRM\PerformanceReview\Entities\PerformanceReview;
use App\Domain\HRM\PerformanceReview\Repositories\PerformanceReviewRepositoryInterface;

/**
 * Aturan bisnis Performance Review yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class PerformanceReviewDomainService
{
    public function __construct(
        protected readonly PerformanceReviewRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(PerformanceReview $entity): void {}

    public function ensureCanUpdate(PerformanceReview $entity): void {}

    public function ensureCanDelete(PerformanceReview $entity): void {}
}
