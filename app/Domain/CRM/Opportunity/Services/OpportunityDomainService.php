<?php

declare(strict_types=1);

namespace App\Domain\CRM\Opportunity\Services;

use App\Domain\CRM\Opportunity\Entities\Opportunity;
use App\Domain\CRM\Opportunity\Repositories\OpportunityRepositoryInterface;

/**
 * Aturan bisnis Opportunity yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class OpportunityDomainService
{
    public function __construct(
        protected readonly OpportunityRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Opportunity $entity): void {}

    public function ensureCanUpdate(Opportunity $entity): void {}

    public function ensureCanDelete(Opportunity $entity): void {}
}
