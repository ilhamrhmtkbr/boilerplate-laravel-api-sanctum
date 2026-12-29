<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseReturn\Actions;

use App\Application\Procurement\PurchaseReturn\DTOs\PurchaseReturnData;
use App\Domain\Procurement\PurchaseReturn\Entities\PurchaseReturn;
use App\Domain\Procurement\PurchaseReturn\Repositories\PurchaseReturnRepositoryInterface;
use App\Domain\Procurement\PurchaseReturn\Services\PurchaseReturnDomainService;

class CreatePurchaseReturnAction
{
    public function __construct(
        private readonly PurchaseReturnRepositoryInterface $repository,
        private readonly PurchaseReturnDomainService $service,
    ) {}

    public function handle(PurchaseReturnData $data): PurchaseReturn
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
        $entity = PurchaseReturn::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
