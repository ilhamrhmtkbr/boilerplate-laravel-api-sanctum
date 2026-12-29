<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMember\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ProjectMemberQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Project\ProjectMember\Entities\ProjectMember> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
