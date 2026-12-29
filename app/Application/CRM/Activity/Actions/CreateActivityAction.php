<?php

declare(strict_types=1);

namespace App\Application\CRM\Activity\Actions;

use App\Application\CRM\Activity\DTOs\ActivityData;
use App\Domain\CRM\Activity\Entities\Activity;
use App\Domain\CRM\Activity\Repositories\ActivityRepositoryInterface;
use App\Domain\CRM\Activity\Services\ActivityDomainService;

class CreateActivityAction
{
    public function __construct(
        private readonly ActivityRepositoryInterface $repository,
        private readonly ActivityDomainService $service,
    ) {}

    public function handle(ActivityData $data): Activity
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
        $entity = Activity::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
