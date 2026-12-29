<?php

declare(strict_types=1);

namespace App\Application\CRM\Opportunity\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface OpportunityQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\CRM\Opportunity\Entities\Opportunity> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
