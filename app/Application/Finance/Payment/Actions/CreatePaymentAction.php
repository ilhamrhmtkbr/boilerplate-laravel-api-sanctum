<?php

declare(strict_types=1);

namespace App\Application\Finance\Payment\Actions;

use App\Application\Finance\Payment\DTOs\PaymentData;
use App\Domain\Finance\Payment\Entities\Payment;
use App\Domain\Finance\Payment\Repositories\PaymentRepositoryInterface;
use App\Domain\Finance\Payment\Services\PaymentDomainService;

class CreatePaymentAction
{
    public function __construct(
        private readonly PaymentRepositoryInterface $repository,
        private readonly PaymentDomainService $service,
    ) {}

    public function handle(PaymentData $data): Payment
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
        $entity = Payment::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
