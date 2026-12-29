<?php

declare(strict_types=1);

namespace App\Domain\Procurement\Vendor\Repositories;

use App\Domain\Procurement\Vendor\Entities\Vendor;
use App\Domain\Procurement\Vendor\Exceptions\VendorNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface VendorRepositoryInterface
{
    public function findById(int $id): ?Vendor;

    /** @throws VendorNotFoundException */
    public function findOrFail(int $id): Vendor;

    public function save(Vendor $entity): Vendor;

    public function delete(Vendor $entity): void;
}
