<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetMaintenance\Repositories;

use App\Domain\Asset\AssetMaintenance\Entities\AssetMaintenance;
use App\Domain\Asset\AssetMaintenance\Exceptions\AssetMaintenanceNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface AssetMaintenanceRepositoryInterface
{
    public function findById(int $id): ?AssetMaintenance;

    /** @throws AssetMaintenanceNotFoundException */
    public function findOrFail(int $id): AssetMaintenance;

    public function save(AssetMaintenance $entity): AssetMaintenance;

    public function delete(AssetMaintenance $entity): void;
}
