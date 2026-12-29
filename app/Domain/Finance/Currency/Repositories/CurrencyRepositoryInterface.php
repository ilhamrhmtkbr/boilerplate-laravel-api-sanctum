<?php

declare(strict_types=1);

namespace App\Domain\Finance\Currency\Repositories;

use App\Domain\Finance\Currency\Entities\Currency;
use App\Domain\Finance\Currency\Exceptions\CurrencyNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface CurrencyRepositoryInterface
{
    public function findById(int $id): ?Currency;

    /** @throws CurrencyNotFoundException */
    public function findOrFail(int $id): Currency;

    public function save(Currency $entity): Currency;

    public function delete(Currency $entity): void;
}
