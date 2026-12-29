<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDepreciation\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface AssetDepreciationQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Asset\AssetDepreciation\Entities\AssetDepreciation> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
