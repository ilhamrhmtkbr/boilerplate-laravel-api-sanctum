<?php

declare(strict_types=1);

namespace App\Application\Project\Project\Actions;

use App\Application\Project\Project\DTOs\ProjectData;
use App\Domain\Project\Project\Entities\Project;
use App\Domain\Project\Project\Repositories\ProjectRepositoryInterface;
use App\Domain\Project\Project\Services\ProjectDomainService;

class CreateProjectAction
{
    public function __construct(
        private readonly ProjectRepositoryInterface $repository,
        private readonly ProjectDomainService $service,
    ) {}

    public function handle(ProjectData $data): Project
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
        $entity = Project::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
