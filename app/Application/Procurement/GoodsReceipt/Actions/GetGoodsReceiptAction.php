<?php

declare(strict_types=1);

namespace App\Application\Procurement\GoodsReceipt\Actions;

use App\Domain\Procurement\GoodsReceipt\Entities\GoodsReceipt;
use App\Domain\Procurement\GoodsReceipt\Repositories\GoodsReceiptRepositoryInterface;

class GetGoodsReceiptAction
{
    public function __construct(
        private readonly GoodsReceiptRepositoryInterface $repository,
    ) {}

    public function handle(int $id): GoodsReceipt
    {
        return $this->repository->findOrFail($id);
    }
}
