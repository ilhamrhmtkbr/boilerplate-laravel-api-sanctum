<?php

declare(strict_types=1);

namespace App\Application\CRM\FollowUp\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface FollowUpQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\CRM\FollowUp\Entities\FollowUp> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
