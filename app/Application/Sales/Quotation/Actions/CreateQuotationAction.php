<?php

declare(strict_types=1);

namespace App\Application\Sales\Quotation\Actions;

use App\Application\Sales\Quotation\DTOs\QuotationData;
use App\Domain\Sales\Quotation\Entities\Quotation;
use App\Domain\Sales\Quotation\Repositories\QuotationRepositoryInterface;
use App\Domain\Sales\Quotation\Services\QuotationDomainService;

class CreateQuotationAction
{
    public function __construct(
        private readonly QuotationRepositoryInterface $repository,
        private readonly QuotationDomainService $service,
    ) {}

    public function handle(QuotationData $data): Quotation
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
        $entity = Quotation::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
