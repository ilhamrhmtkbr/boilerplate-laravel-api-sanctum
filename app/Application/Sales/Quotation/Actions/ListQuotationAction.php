<?php

declare(strict_types=1);

namespace App\Application\Sales\Quotation\Actions;

use App\Application\Sales\Quotation\Contracts\QuotationQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListQuotationAction
{
    public function __construct(
        private readonly QuotationQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Sales\Quotation\Entities\Quotation> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
