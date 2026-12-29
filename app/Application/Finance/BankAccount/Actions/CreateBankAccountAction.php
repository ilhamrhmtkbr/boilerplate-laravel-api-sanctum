<?php

declare(strict_types=1);

namespace App\Application\Finance\BankAccount\Actions;

use App\Application\Finance\BankAccount\DTOs\BankAccountData;
use App\Domain\Finance\BankAccount\Entities\BankAccount;
use App\Domain\Finance\BankAccount\Repositories\BankAccountRepositoryInterface;
use App\Domain\Finance\BankAccount\Services\BankAccountDomainService;

class CreateBankAccountAction
{
    public function __construct(
        private readonly BankAccountRepositoryInterface $repository,
        private readonly BankAccountDomainService $service,
    ) {}

    public function handle(BankAccountData $data): BankAccount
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
        $entity = BankAccount::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
