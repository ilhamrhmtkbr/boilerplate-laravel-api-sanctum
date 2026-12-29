<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseReturn\Repositories;

use App\Domain\Procurement\PurchaseReturn\Entities\PurchaseReturn;
use App\Domain\Procurement\PurchaseReturn\Exceptions\PurchaseReturnNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PurchaseReturnRepositoryInterface
{
    public function findById(int $id): ?PurchaseReturn;

    /** @throws PurchaseReturnNotFoundException */
    public function findOrFail(int $id): PurchaseReturn;

    public function save(PurchaseReturn $entity): PurchaseReturn;

    public function delete(PurchaseReturn $entity): void;
}
