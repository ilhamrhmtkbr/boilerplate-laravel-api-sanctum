<?php

declare(strict_types=1);

namespace App\Application\HRM\Payroll\Actions;

use App\Application\HRM\Payroll\DTOs\PayrollData;
use App\Domain\HRM\Payroll\Entities\Payroll;
use App\Domain\HRM\Payroll\Repositories\PayrollRepositoryInterface;
use App\Domain\HRM\Payroll\Services\PayrollDomainService;

class CreatePayrollAction
{
    public function __construct(
        private readonly PayrollRepositoryInterface $repository,
        private readonly PayrollDomainService $service,
    ) {}

    public function handle(PayrollData $data): Payroll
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
        $entity = Payroll::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
