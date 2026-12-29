<?php

declare(strict_types=1);

namespace App\Application\Finance\Invoice\Actions;

use App\Application\Finance\Invoice\DTOs\InvoiceData;
use App\Domain\Finance\Invoice\Entities\Invoice;
use App\Domain\Finance\Invoice\Repositories\InvoiceRepositoryInterface;
use App\Domain\Finance\Invoice\Services\InvoiceDomainService;

class CreateInvoiceAction
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $repository,
        private readonly InvoiceDomainService $service,
    ) {}

    public function handle(InvoiceData $data): Invoice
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
        $entity = Invoice::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
