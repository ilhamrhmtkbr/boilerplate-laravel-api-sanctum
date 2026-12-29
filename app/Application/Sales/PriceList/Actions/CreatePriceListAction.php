<?php

declare(strict_types=1);

namespace App\Application\Sales\PriceList\Actions;

use App\Application\Sales\PriceList\DTOs\PriceListData;
use App\Domain\Sales\PriceList\Entities\PriceList;
use App\Domain\Sales\PriceList\Repositories\PriceListRepositoryInterface;
use App\Domain\Sales\PriceList\Services\PriceListDomainService;

class CreatePriceListAction
{
    public function __construct(
        private readonly PriceListRepositoryInterface $repository,
        private readonly PriceListDomainService $service,
    ) {}

    public function handle(PriceListData $data): PriceList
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
        $entity = PriceList::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
