<?php

declare(strict_types=1);

namespace App\Application\Finance\CostCenter\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface CostCenterQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Finance\CostCenter\Entities\CostCenter> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
