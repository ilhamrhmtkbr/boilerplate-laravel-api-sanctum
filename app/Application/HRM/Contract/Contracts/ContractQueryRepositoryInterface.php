<?php

declare(strict_types=1);

namespace App\Application\HRM\Contract\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ContractQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\Contract\Entities\Contract> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
