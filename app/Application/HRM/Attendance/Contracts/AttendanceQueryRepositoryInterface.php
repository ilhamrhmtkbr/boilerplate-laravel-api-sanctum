<?php

declare(strict_types=1);

namespace App\Application\HRM\Attendance\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface AttendanceQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\Attendance\Entities\Attendance> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
