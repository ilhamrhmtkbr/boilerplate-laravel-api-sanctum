<?php

declare(strict_types=1);

namespace App\Domain\Sales\SalesOrderItem\Repositories;

use App\Domain\Sales\SalesOrderItem\Entities\SalesOrderItem;
use App\Domain\Sales\SalesOrderItem\Exceptions\SalesOrderItemNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface SalesOrderItemRepositoryInterface
{
    public function findById(int $id): ?SalesOrderItem;

    /** @throws SalesOrderItemNotFoundException */
    public function findOrFail(int $id): SalesOrderItem;

    public function save(SalesOrderItem $entity): SalesOrderItem;

    public function delete(SalesOrderItem $entity): void;
}
