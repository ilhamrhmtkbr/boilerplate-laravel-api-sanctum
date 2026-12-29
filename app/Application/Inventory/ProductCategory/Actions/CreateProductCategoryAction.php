<?php

declare(strict_types=1);

namespace App\Application\Inventory\ProductCategory\Actions;

use App\Application\Inventory\ProductCategory\DTOs\ProductCategoryData;
use App\Domain\Inventory\ProductCategory\Entities\ProductCategory;
use App\Domain\Inventory\ProductCategory\Repositories\ProductCategoryRepositoryInterface;
use App\Domain\Inventory\ProductCategory\Services\ProductCategoryDomainService;

class CreateProductCategoryAction
{
    public function __construct(
        private readonly ProductCategoryRepositoryInterface $repository,
        private readonly ProductCategoryDomainService $service,
    ) {}

    public function handle(ProductCategoryData $data): ProductCategory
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
        $entity = ProductCategory::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
