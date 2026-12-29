<?php

declare(strict_types=1);

namespace App\Domain\Procurement\GoodsReceipt\Repositories;

use App\Domain\Procurement\GoodsReceipt\Entities\GoodsReceipt;
use App\Domain\Procurement\GoodsReceipt\Exceptions\GoodsReceiptNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface GoodsReceiptRepositoryInterface
{
    public function findById(int $id): ?GoodsReceipt;

    /** @throws GoodsReceiptNotFoundException */
    public function findOrFail(int $id): GoodsReceipt;

    public function save(GoodsReceipt $entity): GoodsReceipt;

    public function delete(GoodsReceipt $entity): void;
}
