<?php

declare(strict_types=1);

namespace App\Domain\CRM\FollowUp\Services;

use App\Domain\CRM\FollowUp\Entities\FollowUp;
use App\Domain\CRM\FollowUp\Repositories\FollowUpRepositoryInterface;

/**
 * Aturan bisnis Follow Up yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class FollowUpDomainService
{
    public function __construct(
        protected readonly FollowUpRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(FollowUp $entity): void {}

    public function ensureCanUpdate(FollowUp $entity): void {}

    public function ensureCanDelete(FollowUp $entity): void {}
}
