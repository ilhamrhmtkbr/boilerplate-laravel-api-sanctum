<?php

declare(strict_types=1);

namespace App\Domain\Sales\SalesOrder\Repositories;

use App\Domain\Sales\SalesOrder\Entities\SalesOrder;
use App\Domain\Sales\SalesOrder\Exceptions\SalesOrderNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface SalesOrderRepositoryInterface
{
    public function findById(int $id): ?SalesOrder;

    /** @throws SalesOrderNotFoundException */
    public function findOrFail(int $id): SalesOrder;

    public function save(SalesOrder $entity): SalesOrder;

    public function delete(SalesOrder $entity): void;
}
