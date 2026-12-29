<?php

declare(strict_types=1);

namespace App\Application\Sales\DeliveryOrder\Actions;

use App\Application\Sales\DeliveryOrder\DTOs\DeliveryOrderData;
use App\Domain\Sales\DeliveryOrder\Entities\DeliveryOrder;
use App\Domain\Sales\DeliveryOrder\Repositories\DeliveryOrderRepositoryInterface;
use App\Domain\Sales\DeliveryOrder\Services\DeliveryOrderDomainService;

class CreateDeliveryOrderAction
{
    public function __construct(
        private readonly DeliveryOrderRepositoryInterface $repository,
        private readonly DeliveryOrderDomainService $service,
    ) {}

    public function handle(DeliveryOrderData $data): DeliveryOrder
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
        $entity = DeliveryOrder::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
