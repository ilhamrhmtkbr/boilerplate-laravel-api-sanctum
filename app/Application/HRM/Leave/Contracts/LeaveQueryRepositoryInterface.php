<?php

declare(strict_types=1);

namespace App\Application\HRM\Leave\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface LeaveQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\Leave\Entities\Leave> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
