<?php

declare(strict_types=1);

namespace App\Domain\HRM\Leave\Services;

use App\Domain\HRM\Leave\Entities\Leave;
use App\Domain\HRM\Leave\Repositories\LeaveRepositoryInterface;

/**
 * Aturan bisnis Leave yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class LeaveDomainService
{
    public function __construct(
        protected readonly LeaveRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(Leave $entity): void {}

    public function ensureCanUpdate(Leave $entity): void {}

    public function ensureCanDelete(Leave $entity): void {}
}
