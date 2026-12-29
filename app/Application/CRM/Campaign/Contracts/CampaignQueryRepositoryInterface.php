<?php

declare(strict_types=1);

namespace App\Application\CRM\Campaign\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface CampaignQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\CRM\Campaign\Entities\Campaign> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
