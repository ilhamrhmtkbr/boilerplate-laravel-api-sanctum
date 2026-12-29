<?php

declare(strict_types=1);

namespace App\Application\Finance\Account\Actions;

use App\Application\Finance\Account\DTOs\AccountData;
use App\Domain\Finance\Account\Entities\Account;
use App\Domain\Finance\Account\Repositories\AccountRepositoryInterface;
use App\Domain\Finance\Account\Services\AccountDomainService;

class CreateAccountAction
{
    public function __construct(
        private readonly AccountRepositoryInterface $repository,
        private readonly AccountDomainService $service,
    ) {}

    public function handle(AccountData $data): Account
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
        $entity = Account::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
