<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMember\Actions;

use App\Application\Project\ProjectMember\DTOs\ProjectMemberData;
use App\Domain\Project\ProjectMember\Entities\ProjectMember;
use App\Domain\Project\ProjectMember\Repositories\ProjectMemberRepositoryInterface;
use App\Domain\Project\ProjectMember\Services\ProjectMemberDomainService;

class CreateProjectMemberAction
{
    public function __construct(
        private readonly ProjectMemberRepositoryInterface $repository,
        private readonly ProjectMemberDomainService $service,
    ) {}

    public function handle(ProjectMemberData $data): ProjectMember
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
        $entity = ProjectMember::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
