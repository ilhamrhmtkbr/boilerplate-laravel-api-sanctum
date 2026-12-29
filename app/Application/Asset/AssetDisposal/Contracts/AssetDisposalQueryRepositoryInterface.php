<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDisposal\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface AssetDisposalQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Asset\AssetDisposal\Entities\AssetDisposal> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
