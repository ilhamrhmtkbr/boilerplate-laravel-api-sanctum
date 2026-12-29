<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetDepreciation\Repositories;

use App\Domain\Asset\AssetDepreciation\Entities\AssetDepreciation;
use App\Domain\Asset\AssetDepreciation\Exceptions\AssetDepreciationNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface AssetDepreciationRepositoryInterface
{
    public function findById(int $id): ?AssetDepreciation;

    /** @throws AssetDepreciationNotFoundException */
    public function findOrFail(int $id): AssetDepreciation;

    public function save(AssetDepreciation $entity): AssetDepreciation;

    public function delete(AssetDepreciation $entity): void;
}
