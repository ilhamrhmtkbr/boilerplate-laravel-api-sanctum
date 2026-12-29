<?php

declare(strict_types=1);

namespace App\Application\HRM\Recruitment\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface RecruitmentQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\Recruitment\Entities\Recruitment> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
