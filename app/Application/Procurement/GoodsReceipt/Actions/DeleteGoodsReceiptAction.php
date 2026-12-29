<?php

declare(strict_types=1);

namespace App\Application\Procurement\GoodsReceipt\Actions;

use App\Domain\Procurement\GoodsReceipt\Repositories\GoodsReceiptRepositoryInterface;
use App\Domain\Procurement\GoodsReceipt\Services\GoodsReceiptDomainService;

class DeleteGoodsReceiptAction
{
    public function __construct(
        private readonly GoodsReceiptRepositoryInterface $repository,
        private readonly GoodsReceiptDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
