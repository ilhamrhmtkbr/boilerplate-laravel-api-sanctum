<?php

declare(strict_types=1);

namespace App\Application\HRM\Contract\Actions;

use App\Application\HRM\Contract\DTOs\ContractData;
use App\Domain\HRM\Contract\Entities\Contract;
use App\Domain\HRM\Contract\Repositories\ContractRepositoryInterface;
use App\Domain\HRM\Contract\Services\ContractDomainService;

class CreateContractAction
{
    public function __construct(
        private readonly ContractRepositoryInterface $repository,
        private readonly ContractDomainService $service,
    ) {}

    public function handle(ContractData $data): Contract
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
        $entity = Contract::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
