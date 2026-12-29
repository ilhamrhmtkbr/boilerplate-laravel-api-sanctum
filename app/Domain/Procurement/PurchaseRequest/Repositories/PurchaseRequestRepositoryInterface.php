<?php

declare(strict_types=1);

namespace App\Domain\Procurement\PurchaseRequest\Repositories;

use App\Domain\Procurement\PurchaseRequest\Entities\PurchaseRequest;
use App\Domain\Procurement\PurchaseRequest\Exceptions\PurchaseRequestNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface PurchaseRequestRepositoryInterface
{
    public function findById(int $id): ?PurchaseRequest;

    /** @throws PurchaseRequestNotFoundException */
    public function findOrFail(int $id): PurchaseRequest;

    public function save(PurchaseRequest $entity): PurchaseRequest;

    public function delete(PurchaseRequest $entity): void;
}
