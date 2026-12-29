<?php

declare(strict_types=1);

namespace App\Application\HRM\Training\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface TrainingQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\HRM\Training\Entities\Training> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
