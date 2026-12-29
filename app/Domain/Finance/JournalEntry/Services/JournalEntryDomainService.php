<?php

declare(strict_types=1);

namespace App\Domain\Finance\JournalEntry\Services;

use App\Domain\Finance\JournalEntry\Entities\JournalEntry;
use App\Domain\Finance\JournalEntry\Repositories\JournalEntryRepositoryInterface;

/**
 * Aturan bisnis Journal Entry yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class JournalEntryDomainService
{
    public function __construct(
        protected readonly JournalEntryRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(JournalEntry $entity): void {}

    public function ensureCanUpdate(JournalEntry $entity): void {}

    public function ensureCanDelete(JournalEntry $entity): void {}
}
