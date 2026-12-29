<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMilestone\Actions;

use App\Application\Project\ProjectMilestone\DTOs\ProjectMilestoneData;
use App\Domain\Project\ProjectMilestone\Entities\ProjectMilestone;
use App\Domain\Project\ProjectMilestone\Repositories\ProjectMilestoneRepositoryInterface;
use App\Domain\Project\ProjectMilestone\Services\ProjectMilestoneDomainService;

class CreateProjectMilestoneAction
{
    public function __construct(
        private readonly ProjectMilestoneRepositoryInterface $repository,
        private readonly ProjectMilestoneDomainService $service,
    ) {}

    public function handle(ProjectMilestoneData $data): ProjectMilestone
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
        $entity = ProjectMilestone::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
