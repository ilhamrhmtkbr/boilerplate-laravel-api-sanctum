<?php

declare(strict_types=1);

namespace App\Application\Procurement\PurchaseRequest\Actions;

use App\Application\Procurement\PurchaseRequest\DTOs\PurchaseRequestData;
use App\Domain\Procurement\PurchaseRequest\Entities\PurchaseRequest;
use App\Domain\Procurement\PurchaseRequest\Repositories\PurchaseRequestRepositoryInterface;
use App\Domain\Procurement\PurchaseRequest\Services\PurchaseRequestDomainService;

class CreatePurchaseRequestAction
{
    public function __construct(
        private readonly PurchaseRequestRepositoryInterface $repository,
        private readonly PurchaseRequestDomainService $service,
    ) {}

    public function handle(PurchaseRequestData $data): PurchaseRequest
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
        $entity = PurchaseRequest::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
