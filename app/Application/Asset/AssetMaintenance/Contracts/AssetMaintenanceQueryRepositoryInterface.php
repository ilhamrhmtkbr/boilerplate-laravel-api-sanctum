<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetMaintenance\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface AssetMaintenanceQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Asset\AssetMaintenance\Entities\AssetMaintenance> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
