<?php

declare(strict_types=1);

namespace App\Domain\Finance\TaxRate\Repositories;

use App\Domain\Finance\TaxRate\Entities\TaxRate;
use App\Domain\Finance\TaxRate\Exceptions\TaxRateNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface TaxRateRepositoryInterface
{
    public function findById(int $id): ?TaxRate;

    /** @throws TaxRateNotFoundException */
    public function findOrFail(int $id): TaxRate;

    public function save(TaxRate $entity): TaxRate;

    public function delete(TaxRate $entity): void;
}
