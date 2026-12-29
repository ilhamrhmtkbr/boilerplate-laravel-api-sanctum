<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetTransfer\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface AssetTransferQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Asset\AssetTransfer\Entities\AssetTransfer> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
