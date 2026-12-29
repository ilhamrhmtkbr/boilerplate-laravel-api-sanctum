<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrderItem\Actions;

use App\Application\Procurement\PurchaseOrderItem\DTOs\PurchaseOrderItemData;
use App\Domain\Procurement\PurchaseOrderItem\Entities\PurchaseOrderItem;
use App\Domain\Procurement\PurchaseOrderItem\Repositories\PurchaseOrderItemRepositoryInterface;
use App\Domain\Procurement\PurchaseOrderItem\Services\PurchaseOrderItemDomainService;

class CreatePurchaseOrderItemAction
{
    public function __construct(
        private readonly PurchaseOrderItemRepositoryInterface $repository,
        private readonly PurchaseOrderItemDomainService $service,
    ) {}

    public function handle(PurchaseOrderItemData $data): PurchaseOrderItem
    {
        // CRUD satu tabel tidak butuh transaksi. Kalau nanti Action ini menulis ke
        // beberapa tabel, bungkus supaya semuanya tersimpan atau batal bersama:
        //
        //   return DB::transaction(function () use ($data) {
        //       $header = $this->repository->save(...);   // tabel 1
        //       $this->details->saveFor($header, ...);    // tabel 2
        //       return $header;
        //   });
        //
        // (tambahkan: use Illuminate\Support\Facades\DB;)
        $entity = PurchaseOrderItem::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
