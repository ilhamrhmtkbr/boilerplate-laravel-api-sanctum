<?php

declare(strict_types=1);

namespace App\Application\Sales\DeliveryOrder\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface DeliveryOrderQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Sales\DeliveryOrder\Entities\DeliveryOrder> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
