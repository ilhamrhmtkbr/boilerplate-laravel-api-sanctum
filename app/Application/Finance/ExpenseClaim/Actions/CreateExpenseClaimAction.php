<?php

declare(strict_types=1);

namespace App\Application\Finance\ExpenseClaim\Actions;

use App\Application\Finance\ExpenseClaim\DTOs\ExpenseClaimData;
use App\Domain\Finance\ExpenseClaim\Entities\ExpenseClaim;
use App\Domain\Finance\ExpenseClaim\Repositories\ExpenseClaimRepositoryInterface;
use App\Domain\Finance\ExpenseClaim\Services\ExpenseClaimDomainService;

class CreateExpenseClaimAction
{
    public function __construct(
        private readonly ExpenseClaimRepositoryInterface $repository,
        private readonly ExpenseClaimDomainService $service,
    ) {}

    public function handle(ExpenseClaimData $data): ExpenseClaim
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
        $entity = ExpenseClaim::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
