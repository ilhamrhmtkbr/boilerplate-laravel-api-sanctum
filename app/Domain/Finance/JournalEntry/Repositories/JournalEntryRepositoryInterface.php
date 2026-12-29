<?php

declare(strict_types=1);

namespace App\Domain\Finance\JournalEntry\Repositories;

use App\Domain\Finance\JournalEntry\Entities\JournalEntry;
use App\Domain\Finance\JournalEntry\Exceptions\JournalEntryNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface JournalEntryRepositoryInterface
{
    public function findById(int $id): ?JournalEntry;

    /** @throws JournalEntryNotFoundException */
    public function findOrFail(int $id): JournalEntry;

    public function save(JournalEntry $entity): JournalEntry;

    public function delete(JournalEntry $entity): void;
}
