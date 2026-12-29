<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTask\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ProjectTaskQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Project\ProjectTask\Entities\ProjectTask> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
