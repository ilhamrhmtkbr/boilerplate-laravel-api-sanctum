<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTask\Actions;

use App\Application\Project\ProjectTask\DTOs\ProjectTaskData;
use App\Domain\Project\ProjectTask\Entities\ProjectTask;
use App\Domain\Project\ProjectTask\Repositories\ProjectTaskRepositoryInterface;
use App\Domain\Project\ProjectTask\Services\ProjectTaskDomainService;

class CreateProjectTaskAction
{
    public function __construct(
        private readonly ProjectTaskRepositoryInterface $repository,
        private readonly ProjectTaskDomainService $service,
    ) {}

    public function handle(ProjectTaskData $data): ProjectTask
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
        $entity = ProjectTask::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
