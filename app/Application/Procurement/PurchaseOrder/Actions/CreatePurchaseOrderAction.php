<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseOrder\Actions;

use App\Application\Procurement\PurchaseOrder\DTOs\PurchaseOrderData;
use App\Domain\Procurement\PurchaseOrder\Entities\PurchaseOrder;
use App\Domain\Procurement\PurchaseOrder\Repositories\PurchaseOrderRepositoryInterface;
use App\Domain\Procurement\PurchaseOrder\Services\PurchaseOrderDomainService;

class CreatePurchaseOrderAction
{
    public function __construct(
        private readonly PurchaseOrderRepositoryInterface $repository,
        private readonly PurchaseOrderDomainService $service,
    ) {}

    public function handle(PurchaseOrderData $data): PurchaseOrder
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
        $entity = PurchaseOrder::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
