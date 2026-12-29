<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDepreciation\Actions;

use App\Application\Asset\AssetDepreciation\DTOs\AssetDepreciationData;
use App\Domain\Asset\AssetDepreciation\Entities\AssetDepreciation;
use App\Domain\Asset\AssetDepreciation\Repositories\AssetDepreciationRepositoryInterface;
use App\Domain\Asset\AssetDepreciation\Services\AssetDepreciationDomainService;

class CreateAssetDepreciationAction
{
    public function __construct(
        private readonly AssetDepreciationRepositoryInterface $repository,
        private readonly AssetDepreciationDomainService $service,
    ) {}

    public function handle(AssetDepreciationData $data): AssetDepreciation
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
        $entity = AssetDepreciation::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
