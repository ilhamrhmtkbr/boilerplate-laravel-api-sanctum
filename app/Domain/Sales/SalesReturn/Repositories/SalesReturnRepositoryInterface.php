<?php

declare(strict_types=1);

namespace App\Domain\Sales\SalesReturn\Repositories;

use App\Domain\Sales\SalesReturn\Entities\SalesReturn;
use App\Domain\Sales\SalesReturn\Exceptions\SalesReturnNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface SalesReturnRepositoryInterface
{
    public function findById(int $id): ?SalesReturn;

    /** @throws SalesReturnNotFoundException */
    public function findOrFail(int $id): SalesReturn;

    public function save(SalesReturn $entity): SalesReturn;

    public function delete(SalesReturn $entity): void;
}
