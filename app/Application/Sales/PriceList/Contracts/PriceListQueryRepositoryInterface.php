<?php

declare(strict_types=1);

namespace App\Application\Sales\PriceList\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface PriceListQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Sales\PriceList\Entities\PriceList> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
