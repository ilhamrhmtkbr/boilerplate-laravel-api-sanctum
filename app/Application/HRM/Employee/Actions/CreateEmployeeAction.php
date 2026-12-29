<?php

declare(strict_types=1);

namespace App\Application\HRM\Employee\Actions;

use App\Application\HRM\Employee\DTOs\EmployeeData;
use App\Domain\HRM\Employee\Entities\Employee;
use App\Domain\HRM\Employee\Repositories\EmployeeRepositoryInterface;
use App\Domain\HRM\Employee\Services\EmployeeDomainService;

class CreateEmployeeAction
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $repository,
        private readonly EmployeeDomainService $service,
    ) {}

    public function handle(EmployeeData $data): Employee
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
        $entity = Employee::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
