<?php

declare(strict_types=1);

namespace App\Application\CRM\FollowUp\Actions;

use App\Application\CRM\FollowUp\DTOs\FollowUpData;
use App\Domain\CRM\FollowUp\Entities\FollowUp;
use App\Domain\CRM\FollowUp\Repositories\FollowUpRepositoryInterface;
use App\Domain\CRM\FollowUp\Services\FollowUpDomainService;

class CreateFollowUpAction
{
    public function __construct(
        private readonly FollowUpRepositoryInterface $repository,
        private readonly FollowUpDomainService $service,
    ) {}

    public function handle(FollowUpData $data): FollowUp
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
        $entity = FollowUp::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
