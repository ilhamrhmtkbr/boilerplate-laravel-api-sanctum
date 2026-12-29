<?php

declare(strict_types=1);

namespace App\Application\CRM\Lead\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface LeadQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\CRM\Lead\Entities\Lead> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
