<?php

declare(strict_types=1);

namespace App\Application\HRM\Payroll\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface PayrollQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\Payroll\Entities\Payroll> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
