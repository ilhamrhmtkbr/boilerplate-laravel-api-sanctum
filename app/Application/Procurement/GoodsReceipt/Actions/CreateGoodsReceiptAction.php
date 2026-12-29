<?php

declare(strict_types=1);

namespace App\Application\Procurement\GoodsReceipt\Actions;

use App\Application\Procurement\GoodsReceipt\DTOs\GoodsReceiptData;
use App\Domain\Procurement\GoodsReceipt\Entities\GoodsReceipt;
use App\Domain\Procurement\GoodsReceipt\Repositories\GoodsReceiptRepositoryInterface;
use App\Domain\Procurement\GoodsReceipt\Services\GoodsReceiptDomainService;

class CreateGoodsReceiptAction
{
    public function __construct(
        private readonly GoodsReceiptRepositoryInterface $repository,
        private readonly GoodsReceiptDomainService $service,
    ) {}

    public function handle(GoodsReceiptData $data): GoodsReceipt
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
        $entity = GoodsReceipt::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
