<?php

declare(strict_types=1);

namespace App\Application\HRM\Recruitment\Actions;

use App\Application\HRM\Recruitment\DTOs\RecruitmentData;
use App\Domain\HRM\Recruitment\Entities\Recruitment;
use App\Domain\HRM\Recruitment\Repositories\RecruitmentRepositoryInterface;
use App\Domain\HRM\Recruitment\Services\RecruitmentDomainService;

class CreateRecruitmentAction
{
    public function __construct(
        private readonly RecruitmentRepositoryInterface $repository,
        private readonly RecruitmentDomainService $service,
    ) {}

    public function handle(RecruitmentData $data): Recruitment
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
        $entity = Recruitment::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
