<?php

declare(strict_types=1);

namespace App\Application\Asset\Asset\Actions;

use App\Application\Asset\Asset\DTOs\AssetData;
use App\Domain\Asset\Asset\Entities\Asset;
use App\Domain\Asset\Asset\Repositories\AssetRepositoryInterface;
use App\Domain\Asset\Asset\Services\AssetDomainService;

class CreateAssetAction
{
    public function __construct(
        private readonly AssetRepositoryInterface $repository,
        private readonly AssetDomainService $service,
    ) {}

    public function handle(AssetData $data): Asset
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
        $entity = Asset::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
