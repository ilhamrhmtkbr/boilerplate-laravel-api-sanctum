<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseOrder\Repositories;

use App\Domain\Procurement\PurchaseOrder\Entities\PurchaseOrder;
use App\Domain\Procurement\PurchaseOrder\Exceptions\PurchaseOrderNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PurchaseOrderRepositoryInterface
{
    public function findById(int $id): ?PurchaseOrder;

    /** @throws PurchaseOrderNotFoundException */
    public function findOrFail(int $id): PurchaseOrder;

    public function save(PurchaseOrder $entity): PurchaseOrder;

    public function delete(PurchaseOrder $entity): void;
}
