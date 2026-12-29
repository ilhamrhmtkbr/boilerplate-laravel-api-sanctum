<?php

declare(strict_types=1);

namespace App\Application\Asset\Asset\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface AssetQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Asset\Asset\Entities\Asset> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
