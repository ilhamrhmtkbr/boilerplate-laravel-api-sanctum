<?php

declare(strict_types=1);

namespace App\Domain\Asset\Asset\Repositories;

use App\Domain\Asset\Asset\Entities\Asset;
use App\Domain\Asset\Asset\Exceptions\AssetNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface AssetRepositoryInterface
{
    public function findById(int $id): ?Asset;

    /** @throws AssetNotFoundException */
    public function findOrFail(int $id): Asset;

    public function save(Asset $entity): Asset;

    public function delete(Asset $entity): void;
}
