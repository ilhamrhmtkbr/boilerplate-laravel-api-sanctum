<?php

declare(strict_types=1);

namespace App\Application\Inventory\Product\Actions;

use App\Application\Inventory\Product\DTOs\ProductData;
use App\Domain\Inventory\Product\Entities\Product;
use App\Domain\Inventory\Product\Repositories\ProductRepositoryInterface;
use App\Domain\Inventory\Product\Services\ProductDomainService;

class CreateProductAction
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository,
        private readonly ProductDomainService $service,
    ) {}

    public function handle(ProductData $data): Product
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
        $entity = Product::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
