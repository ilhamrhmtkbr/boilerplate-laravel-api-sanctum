<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTimesheet\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ProjectTimesheetQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
