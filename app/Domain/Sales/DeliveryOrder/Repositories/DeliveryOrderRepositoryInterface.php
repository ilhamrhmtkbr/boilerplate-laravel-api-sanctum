<?php

declare(strict_types=1);

namespace App\Domain\Sales\DeliveryOrder\Repositories;

use App\Domain\Sales\DeliveryOrder\Entities\DeliveryOrder;
use App\Domain\Sales\DeliveryOrder\Exceptions\DeliveryOrderNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface DeliveryOrderRepositoryInterface
{
    public function findById(int $id): ?DeliveryOrder;

    /** @throws DeliveryOrderNotFoundException */
    public function findOrFail(int $id): DeliveryOrder;

    public function save(DeliveryOrder $entity): DeliveryOrder;

    public function delete(DeliveryOrder $entity): void;
}
