<?php

declare(strict_types=1);

namespace App\Domain\Accounting\ClosingEntry\Repositories;

use App\Domain\Accounting\ClosingEntry\Entities\ClosingEntry;
use App\Domain\Accounting\ClosingEntry\Exceptions\ClosingEntryNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ClosingEntryRepositoryInterface
{
    public function findById(int $id): ?ClosingEntry;

    /** @throws ClosingEntryNotFoundException */
    public function findOrFail(int $id): ClosingEntry;

    public function save(ClosingEntry $entity): ClosingEntry;

    public function delete(ClosingEntry $entity): void;
}
