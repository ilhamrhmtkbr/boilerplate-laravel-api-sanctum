<?php

declare(strict_types=1);

namespace App\Application\Sales\Customer\Actions;

use App\Application\Sales\Customer\DTOs\CustomerData;
use App\Domain\Sales\Customer\Entities\Customer;
use App\Domain\Sales\Customer\Repositories\CustomerRepositoryInterface;
use App\Domain\Sales\Customer\Services\CustomerDomainService;

class CreateCustomerAction
{
    public function __construct(
        private readonly CustomerRepositoryInterface $repository,
        private readonly CustomerDomainService $service,
    ) {}

    public function handle(CustomerData $data): Customer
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
        $entity = Customer::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
