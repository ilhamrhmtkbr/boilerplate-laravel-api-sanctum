<?php

declare(strict_types=1);

namespace App\Application\CRM\Activity\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ActivityQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\CRM\Activity\Entities\Activity> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
