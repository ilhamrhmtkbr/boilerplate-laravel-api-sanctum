<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetCategory\Repositories;

use App\Domain\Asset\AssetCategory\Entities\AssetCategory;
use App\Domain\Asset\AssetCategory\Exceptions\AssetCategoryNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface AssetCategoryRepositoryInterface
{
    public function findById(int $id): ?AssetCategory;

    /** @throws AssetCategoryNotFoundException */
    public function findOrFail(int $id): AssetCategory;

    public function save(AssetCategory $entity): AssetCategory;

    public function delete(AssetCategory $entity): void;
}
