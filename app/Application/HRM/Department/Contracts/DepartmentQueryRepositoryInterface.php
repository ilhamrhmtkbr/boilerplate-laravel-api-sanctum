<?php

declare(strict_types=1);

namespace App\Application\HRM\Department\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface DepartmentQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\Department\Entities\Department> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
