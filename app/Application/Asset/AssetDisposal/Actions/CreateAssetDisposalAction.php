<?php

declare(strict_types=1);

namespace App\Application\Asset\AssetDisposal\Actions;

use App\Application\Asset\AssetDisposal\DTOs\AssetDisposalData;
use App\Domain\Asset\AssetDisposal\Entities\AssetDisposal;
use App\Domain\Asset\AssetDisposal\Repositories\AssetDisposalRepositoryInterface;
use App\Domain\Asset\AssetDisposal\Services\AssetDisposalDomainService;

class CreateAssetDisposalAction
{
    public function __construct(
        private readonly AssetDisposalRepositoryInterface $repository,
        private readonly AssetDisposalDomainService $service,
    ) {}

    public function handle(AssetDisposalData $data): AssetDisposal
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
        $entity = AssetDisposal::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
