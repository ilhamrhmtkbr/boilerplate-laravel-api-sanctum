<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseReturn\Actions;

use App\Domain\Procurement\PurchaseReturn\Entities\PurchaseReturn;
use App\Domain\Procurement\PurchaseReturn\Repositories\PurchaseReturnRepositoryInterface;

class GetPurchaseReturnAction
{
    public function __construct(
        private readonly PurchaseReturnRepositoryInterface $repository,
    ) {}

    public function handle(int $id): PurchaseReturn
    {
        return $this->repository->findOrFail($id);
    }
}
