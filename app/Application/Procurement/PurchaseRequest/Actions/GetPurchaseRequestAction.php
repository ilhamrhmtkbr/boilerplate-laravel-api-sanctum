<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseRequest\Actions;

use App\Domain\Procurement\PurchaseRequest\Entities\PurchaseRequest;
use App\Domain\Procurement\PurchaseRequest\Repositories\PurchaseRequestRepositoryInterface;

class GetPurchaseRequestAction
{
    public function __construct(
        private readonly PurchaseRequestRepositoryInterface $repository,
    ) {}

    public function handle(int $id): PurchaseRequest
    {
        return $this->repository->findOrFail($id);
    }
}
