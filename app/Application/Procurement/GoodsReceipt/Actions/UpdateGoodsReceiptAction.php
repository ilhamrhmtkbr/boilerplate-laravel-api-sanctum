<?php

declare(strict_types=1);

namespace App\Application\Procurement\GoodsReceipt\Actions;

use App\Application\Procurement\GoodsReceipt\DTOs\GoodsReceiptData;
use App\Domain\Procurement\GoodsReceipt\Entities\GoodsReceipt;
use App\Domain\Procurement\GoodsReceipt\Repositories\GoodsReceiptRepositoryInterface;
use App\Domain\Procurement\GoodsReceipt\Services\GoodsReceiptDomainService;

class UpdateGoodsReceiptAction
{
    public function __construct(
        private readonly GoodsReceiptRepositoryInterface $repository,
        private readonly GoodsReceiptDomainService $service,
    ) {}

    public function handle(int $id, GoodsReceiptData $data): GoodsReceipt
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
