<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetCategory\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface AssetCategoryQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Asset\AssetCategory\Entities\AssetCategory> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
