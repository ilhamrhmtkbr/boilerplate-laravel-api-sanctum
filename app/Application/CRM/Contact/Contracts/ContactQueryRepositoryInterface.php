<?php

declare(strict_types=1);

namespace App\Application\CRM\Contact\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ContactQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\CRM\Contact\Entities\Contact> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
