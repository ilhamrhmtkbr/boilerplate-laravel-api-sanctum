<?php

declare(strict_types=1);

namespace App\Application\Sales\SalesReturn\Actions;

use App\Domain\Sales\SalesReturn\Entities\SalesReturn;
use App\Domain\Sales\SalesReturn\Repositories\SalesReturnRepositoryInterface;

class GetSalesReturnAction
{
    public function __construct(
        private readonly SalesReturnRepositoryInterface $repository,
    ) {}

    public function handle(int $id): SalesReturn
    {
        return $this->repository->findOrFail($id);
    }
}
