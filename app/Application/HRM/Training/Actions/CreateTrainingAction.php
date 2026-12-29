<?php

declare(strict_types=1);

namespace App\Application\HRM\Training\Actions;

use App\Application\HRM\Training\DTOs\TrainingData;
use App\Domain\HRM\Training\Entities\Training;
use App\Domain\HRM\Training\Repositories\TrainingRepositoryInterface;
use App\Domain\HRM\Training\Services\TrainingDomainService;

class CreateTrainingAction
{
    public function __construct(
        private readonly TrainingRepositoryInterface $repository,
        private readonly TrainingDomainService $service,
    ) {}

    public function handle(TrainingData $data): Training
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
        $entity = Training::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
