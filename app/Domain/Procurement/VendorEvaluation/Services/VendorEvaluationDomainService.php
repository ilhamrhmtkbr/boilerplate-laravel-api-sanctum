<?php

declare(strict_types=1);

namespace App\Domain\Procurement\VendorEvaluation\Services;

use App\Domain\Procurement\VendorEvaluation\Entities\VendorEvaluation;
use App\Domain\Procurement\VendorEvaluation\Repositories\VendorEvaluationRepositoryInterface;

/**
 * Aturan bisnis Vendor Evaluation yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class VendorEvaluationDomainService
{
    public function __construct(
        protected readonly VendorEvaluationRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(VendorEvaluation $entity): void {}

    public function ensureCanUpdate(VendorEvaluation $entity): void {}

    public function ensureCanDelete(VendorEvaluation $entity): void {}
}
