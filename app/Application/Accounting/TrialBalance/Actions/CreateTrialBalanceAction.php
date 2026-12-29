<?php

declare(strict_types=1);

namespace App\Application\Accounting\TrialBalance\Actions;

use App\Application\Accounting\TrialBalance\DTOs\TrialBalanceData;
use App\Domain\Accounting\TrialBalance\Entities\TrialBalance;
use App\Domain\Accounting\TrialBalance\Repositories\TrialBalanceRepositoryInterface;
use App\Domain\Accounting\TrialBalance\Services\TrialBalanceDomainService;

class CreateTrialBalanceAction
{
    public function __construct(
        private readonly TrialBalanceRepositoryInterface $repository,
        private readonly TrialBalanceDomainService $service,
    ) {}

    public function handle(TrialBalanceData $data): TrialBalance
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
        $entity = TrialBalance::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
