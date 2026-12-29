<?php

declare(strict_types=1);

namespace App\Application\Procurement\Vendor\Actions;

use App\Application\Procurement\Vendor\DTOs\VendorData;
use App\Domain\Procurement\Vendor\Entities\Vendor;
use App\Domain\Procurement\Vendor\Repositories\VendorRepositoryInterface;
use App\Domain\Procurement\Vendor\Services\VendorDomainService;

class CreateVendorAction
{
    public function __construct(
        private readonly VendorRepositoryInterface $repository,
        private readonly VendorDomainService $service,
    ) {}

    public function handle(VendorData $data): Vendor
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
        $entity = Vendor::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
