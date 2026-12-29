<?php

declare(strict_types=1);

namespace App\Domain\Sales\PriceList\Repositories;

use App\Domain\Sales\PriceList\Entities\PriceList;
use App\Domain\Sales\PriceList\Exceptions\PriceListNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PriceListRepositoryInterface
{
    public function findById(int $id): ?PriceList;

    /** @throws PriceListNotFoundException */
    public function findOrFail(int $id): PriceList;

    public function save(PriceList $entity): PriceList;

    public function delete(PriceList $entity): void;
}
