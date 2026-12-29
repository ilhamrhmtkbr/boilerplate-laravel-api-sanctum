<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTimesheet\Actions;

use App\Application\Project\ProjectTimesheet\DTOs\ProjectTimesheetData;
use App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet;
use App\Domain\Project\ProjectTimesheet\Repositories\ProjectTimesheetRepositoryInterface;
use App\Domain\Project\ProjectTimesheet\Services\ProjectTimesheetDomainService;

class CreateProjectTimesheetAction
{
    public function __construct(
        private readonly ProjectTimesheetRepositoryInterface $repository,
        private readonly ProjectTimesheetDomainService $service,
    ) {}

    public function handle(ProjectTimesheetData $data): ProjectTimesheet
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
        $entity = ProjectTimesheet::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
