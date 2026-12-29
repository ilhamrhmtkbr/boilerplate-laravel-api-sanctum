<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMilestone\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ProjectMilestoneQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Project\ProjectMilestone\Entities\ProjectMilestone> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
