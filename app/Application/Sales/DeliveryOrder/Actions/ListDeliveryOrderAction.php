<?php

declare(strict_types=1);

namespace App\Application\Sales\DeliveryOrder\Actions;

use App\Application\Sales\DeliveryOrder\Contracts\DeliveryOrderQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListDeliveryOrderAction
{
    public function __construct(
        private readonly DeliveryOrderQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Sales\DeliveryOrder\Entities\DeliveryOrder> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
