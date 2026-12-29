<?php

declare(strict_types=1);

namespace App\Application\HRM\Employee\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface EmployeeQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\Employee\Entities\Employee> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
