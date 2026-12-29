<?php

declare(strict_types=1);

namespace App\Domain\Accounting\ClosingEntry\Services;

use App\Domain\Accounting\ClosingEntry\Entities\ClosingEntry;
use App\Domain\Accounting\ClosingEntry\Repositories\ClosingEntryRepositoryInterface;

/**
 * Aturan bisnis Closing Entry yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ClosingEntryDomainService
{
    public function __construct(
        protected readonly ClosingEntryRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(ClosingEntry $entity): void {}

    public function ensureCanUpdate(ClosingEntry $entity): void {}

    public function ensureCanDelete(ClosingEntry $entity): void {}
}
