<?php

declare(strict_types=1);

namespace App\Application\Procurement\Vendor\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface VendorQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Procurement\Vendor\Entities\Vendor> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
