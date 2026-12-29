<?php

declare(strict_types=1);

namespace App\Application\Sales\PriceList\Actions;

use App\Application\Sales\PriceList\Contracts\PriceListQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPriceListAction
{
    public function __construct(
        private readonly PriceListQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Sales\PriceList\Entities\PriceList> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
