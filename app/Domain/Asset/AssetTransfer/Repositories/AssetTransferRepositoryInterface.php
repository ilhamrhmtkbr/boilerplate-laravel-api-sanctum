<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetTransfer\Repositories;

use App\Domain\Asset\AssetTransfer\Entities\AssetTransfer;
use App\Domain\Asset\AssetTransfer\Exceptions\AssetTransferNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface AssetTransferRepositoryInterface
{
    public function findById(int $id): ?AssetTransfer;

    /** @throws AssetTransferNotFoundException */
    public function findOrFail(int $id): AssetTransfer;

    public function save(AssetTransfer $entity): AssetTransfer;

    public function delete(AssetTransfer $entity): void;
}
