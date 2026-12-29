<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseOrderItem\Repositories;

use App\Domain\Procurement\PurchaseOrderItem\Entities\PurchaseOrderItem;
use App\Domain\Procurement\PurchaseOrderItem\Exceptions\PurchaseOrderItemNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PurchaseOrderItemRepositoryInterface
{
    public function findById(int $id): ?PurchaseOrderItem;

    /** @throws PurchaseOrderItemNotFoundException */
    public function findOrFail(int $id): PurchaseOrderItem;

    public function save(PurchaseOrderItem $entity): PurchaseOrderItem;

    public function delete(PurchaseOrderItem $entity): void;
}
