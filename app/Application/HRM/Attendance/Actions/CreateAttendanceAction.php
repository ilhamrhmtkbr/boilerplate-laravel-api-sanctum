<?php

declare(strict_types=1);

namespace App\Application\HRM\Attendance\Actions;

use App\Application\HRM\Attendance\DTOs\AttendanceData;
use App\Domain\HRM\Attendance\Entities\Attendance;
use App\Domain\HRM\Attendance\Repositories\AttendanceRepositoryInterface;
use App\Domain\HRM\Attendance\Services\AttendanceDomainService;

class CreateAttendanceAction
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $repository,
        private readonly AttendanceDomainService $service,
    ) {}

    public function handle(AttendanceData $data): Attendance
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
        $entity = Attendance::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
