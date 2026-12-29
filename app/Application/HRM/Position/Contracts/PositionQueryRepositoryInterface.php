<?php

declare(strict_types=1);

namespace App\Application\HRM\Position\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface PositionQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\Position\Entities\Position> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
