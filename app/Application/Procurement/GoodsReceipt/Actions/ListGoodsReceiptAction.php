<?php

declare(strict_types=1);

namespace App\Application\Procurement\GoodsReceipt\Actions;

use App\Application\Procurement\GoodsReceipt\Contracts\GoodsReceiptQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListGoodsReceiptAction
{
    public function __construct(
        private readonly GoodsReceiptQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Procurement\GoodsReceipt\Entities\GoodsReceipt> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
