<?php

declare(strict_types=1);

namespace App\Application\HRM\Department\Actions;

use App\Application\HRM\Department\DTOs\DepartmentData;
use App\Domain\HRM\Department\Entities\Department;
use App\Domain\HRM\Department\Repositories\DepartmentRepositoryInterface;
use App\Domain\HRM\Department\Services\DepartmentDomainService;

class CreateDepartmentAction
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $repository,
        private readonly DepartmentDomainService $service,
    ) {}

    public function handle(DepartmentData $data): Department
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
        $entity = Department::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
