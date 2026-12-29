<?php

declare(strict_types=1);

namespace App\Application\Inventory\UnitOfMeasure\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface UnitOfMeasureQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Inventory\UnitOfMeasure\Entities\UnitOfMeasure> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
