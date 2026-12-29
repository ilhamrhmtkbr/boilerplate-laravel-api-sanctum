<?php

declare(strict_types=1);

namespace App\Application\HRM\Leave\Actions;

use App\Application\HRM\Leave\DTOs\LeaveData;
use App\Domain\HRM\Leave\Entities\Leave;
use App\Domain\HRM\Leave\Repositories\LeaveRepositoryInterface;
use App\Domain\HRM\Leave\Services\LeaveDomainService;

class CreateLeaveAction
{
    public function __construct(
        private readonly LeaveRepositoryInterface $repository,
        private readonly LeaveDomainService $service,
    ) {}

    public function handle(LeaveData $data): Leave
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
        $entity = Leave::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
