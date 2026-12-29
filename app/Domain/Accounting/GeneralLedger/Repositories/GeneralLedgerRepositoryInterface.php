<?php

declare(strict_types=1);

namespace App\Domain\Accounting\GeneralLedger\Repositories;

use App\Domain\Accounting\GeneralLedger\Entities\GeneralLedger;
use App\Domain\Accounting\GeneralLedger\Exceptions\GeneralLedgerNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface GeneralLedgerRepositoryInterface
{
    public function findById(int $id): ?GeneralLedger;

    /** @throws GeneralLedgerNotFoundException */
    public function findOrFail(int $id): GeneralLedger;

    public function save(GeneralLedger $entity): GeneralLedger;

    public function delete(GeneralLedger $entity): void;
}
