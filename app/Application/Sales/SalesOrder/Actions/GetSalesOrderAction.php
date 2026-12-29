<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesOrder\Actions;

use App\Domain\Sales\SalesOrder\Entities\SalesOrder;
use App\Domain\Sales\SalesOrder\Repositories\SalesOrderRepositoryInterface;

class GetSalesOrderAction
{
    public function __construct(
        private readonly SalesOrderRepositoryInterface $repository,
    ) {}

    public function handle(int $id): SalesOrder
    {
        return $this->repository->findOrFail($id);
    }
}
