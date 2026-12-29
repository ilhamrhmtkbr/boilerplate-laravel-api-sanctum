<?php

declare(strict_types=1);

namespace App\Domain\Procurement\GoodsReceipt\Services;

use App\Domain\Procurement\GoodsReceipt\Entities\GoodsReceipt;
use App\Domain\Procurement\GoodsReceipt\Repositories\GoodsReceiptRepositoryInterface;

/**
 * Aturan bisnis Goods Receipt yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class GoodsReceiptDomainService
{
    public function __construct(
        protected readonly GoodsReceiptRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(GoodsReceipt $entity): void {}

    public function ensureCanUpdate(GoodsReceipt $entity): void {}

    public function ensureCanDelete(GoodsReceipt $entity): void {}
}
