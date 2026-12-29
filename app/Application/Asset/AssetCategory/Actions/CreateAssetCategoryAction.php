<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetCategory\Actions;

use App\Application\Asset\AssetCategory\DTOs\AssetCategoryData;
use App\Domain\Asset\AssetCategory\Entities\AssetCategory;
use App\Domain\Asset\AssetCategory\Repositories\AssetCategoryRepositoryInterface;
use App\Domain\Asset\AssetCategory\Services\AssetCategoryDomainService;

class CreateAssetCategoryAction
{
    public function __construct(
        private readonly AssetCategoryRepositoryInterface $repository,
        private readonly AssetCategoryDomainService $service,
    ) {}

    public function handle(AssetCategoryData $data): AssetCategory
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
        $entity = AssetCategory::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
