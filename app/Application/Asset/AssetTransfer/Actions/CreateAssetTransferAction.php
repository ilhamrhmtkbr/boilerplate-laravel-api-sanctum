<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetTransfer\Actions;

use App\Application\Asset\AssetTransfer\DTOs\AssetTransferData;
use App\Domain\Asset\AssetTransfer\Entities\AssetTransfer;
use App\Domain\Asset\AssetTransfer\Repositories\AssetTransferRepositoryInterface;
use App\Domain\Asset\AssetTransfer\Services\AssetTransferDomainService;

class CreateAssetTransferAction
{
    public function __construct(
        private readonly AssetTransferRepositoryInterface $repository,
        private readonly AssetTransferDomainService $service,
    ) {}

    public function handle(AssetTransferData $data): AssetTransfer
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
        $entity = AssetTransfer::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
