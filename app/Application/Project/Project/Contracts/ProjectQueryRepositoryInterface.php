<?php

declare(strict_types=1);

namespace App\Application\Project\Project\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ProjectQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Project\Project\Entities\Project> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
