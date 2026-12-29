<?php

declare(strict_types=1);

namespace App\Domain\Asset\AssetDisposal\Repositories;

use App\Domain\Asset\AssetDisposal\Entities\AssetDisposal;
use App\Domain\Asset\AssetDisposal\Exceptions\AssetDisposalNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface AssetDisposalRepositoryInterface
{
    public function findById(int $id): ?AssetDisposal;

    /** @throws AssetDisposalNotFoundException */
    public function findOrFail(int $id): AssetDisposal;

    public function save(AssetDisposal $entity): AssetDisposal;

    public function delete(AssetDisposal $entity): void;
}
