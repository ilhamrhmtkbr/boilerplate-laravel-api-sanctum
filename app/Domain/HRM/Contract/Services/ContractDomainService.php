<?php

declare(strict_types=1);

namespace App\Domain\HRM\Contract\Services;

use App\Domain\HRM\Contract\Entities\Contract;
use App\Domain\HRM\Contract\Repositories\ContractRepositoryInterface;

/**
 * Aturan bisnis Contract yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ContractDomainService
{
    public function __construct(
        protected readonly ContractRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Contract $entity): void {}

    public function ensureCanUpdate(Contract $entity): void {}

    public function ensureCanDelete(Contract $entity): void {}
}
