<?php

declare(strict_types=1);

namespace App\Application\HRM\Payslip\Actions;

use App\Application\HRM\Payslip\DTOs\PayslipData;
use App\Domain\HRM\Payslip\Entities\Payslip;
use App\Domain\HRM\Payslip\Repositories\PayslipRepositoryInterface;
use App\Domain\HRM\Payslip\Services\PayslipDomainService;

class CreatePayslipAction
{
    public function __construct(
        private readonly PayslipRepositoryInterface $repository,
        private readonly PayslipDomainService $service,
    ) {}

    public function handle(PayslipData $data): Payslip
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
        $entity = Payslip::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
