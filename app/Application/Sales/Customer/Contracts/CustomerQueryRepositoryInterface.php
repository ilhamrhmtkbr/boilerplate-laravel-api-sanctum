<?php

declare(strict_types=1);

namespace App\Application\Sales\Customer\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface CustomerQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Sales\Customer\Entities\Customer> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
