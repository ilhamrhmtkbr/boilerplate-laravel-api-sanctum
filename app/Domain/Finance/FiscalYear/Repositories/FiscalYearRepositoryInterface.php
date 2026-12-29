<?php

declare(strict_types=1);

namespace App\Domain\Finance\FiscalYear\Repositories;

use App\Domain\Finance\FiscalYear\Entities\FiscalYear;
use App\Domain\Finance\FiscalYear\Exceptions\FiscalYearNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface FiscalYearRepositoryInterface
{
    public function findById(int $id): ?FiscalYear;

    /** @throws FiscalYearNotFoundException */
    public function findOrFail(int $id): FiscalYear;

    public function save(FiscalYear $entity): FiscalYear;

    public function delete(FiscalYear $entity): void;
}
