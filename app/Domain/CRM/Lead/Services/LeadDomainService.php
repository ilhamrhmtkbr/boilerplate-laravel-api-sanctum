<?php

declare(strict_types=1);

namespace App\Domain\CRM\Lead\Services;

use App\Domain\CRM\Lead\Entities\Lead;
use App\Domain\CRM\Lead\Repositories\LeadRepositoryInterface;

/**
 * Aturan bisnis Lead yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class LeadDomainService
{
    public function __construct(
        protected readonly LeadRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Lead $entity): void {}

    public function ensureCanUpdate(Lead $entity): void {}

    public function ensureCanDelete(Lead $entity): void {}
}
