<?php

declare(strict_types=1);

namespace App\Application\Procurement\VendorEvaluation\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface VendorEvaluationQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Procurement\VendorEvaluation\Entities\VendorEvaluation> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
