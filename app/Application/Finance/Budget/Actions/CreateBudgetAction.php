<?php

declare(strict_types=1);

namespace App\Application\Finance\Budget\Actions;

use App\Application\Finance\Budget\DTOs\BudgetData;
use App\Domain\Finance\Budget\Entities\Budget;
use App\Domain\Finance\Budget\Repositories\BudgetRepositoryInterface;
use App\Domain\Finance\Budget\Services\BudgetDomainService;

class CreateBudgetAction
{
    public function __construct(
        private readonly BudgetRepositoryInterface $repository,
        private readonly BudgetDomainService $service,
    ) {}

    public function handle(BudgetData $data): Budget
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
        $entity = Budget::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
