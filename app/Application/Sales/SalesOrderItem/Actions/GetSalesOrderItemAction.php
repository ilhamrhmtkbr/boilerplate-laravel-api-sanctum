<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrderItem\Actions;

use App\Domain\Sales\SalesOrderItem\Entities\SalesOrderItem;
use App\Domain\Sales\SalesOrderItem\Repositories\SalesOrderItemRepositoryInterface;

class GetSalesOrderItemAction
{
    public function __construct(
        private readonly SalesOrderItemRepositoryInterface $repository,
    ) {}

    public function handle(int $id): SalesOrderItem
    {
        return $this->repository->findOrFail($id);
    }
}
