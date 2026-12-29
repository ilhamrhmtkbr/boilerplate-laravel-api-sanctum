<?php

declare(strict_types=1);

namespace App\Application\Procurement\VendorEvaluation\Actions;

use App\Application\Procurement\VendorEvaluation\DTOs\VendorEvaluationData;
use App\Domain\Procurement\VendorEvaluation\Entities\VendorEvaluation;
use App\Domain\Procurement\VendorEvaluation\Repositories\VendorEvaluationRepositoryInterface;
use App\Domain\Procurement\VendorEvaluation\Services\VendorEvaluationDomainService;

class CreateVendorEvaluationAction
{
    public function __construct(
        private readonly VendorEvaluationRepositoryInterface $repository,
        private readonly VendorEvaluationDomainService $service,
    ) {}

    public function handle(VendorEvaluationData $data): VendorEvaluation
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
        $entity = VendorEvaluation::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
