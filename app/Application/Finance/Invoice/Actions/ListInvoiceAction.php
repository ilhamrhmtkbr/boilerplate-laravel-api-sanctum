<?php

declare(strict_types=1);

namespace App\Application\Finance\Invoice\Actions;

use App\Application\Finance\Invoice\Contracts\InvoiceQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListInvoiceAction
{
    public function __construct(
        private readonly InvoiceQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\Invoice\Entities\Invoice> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
