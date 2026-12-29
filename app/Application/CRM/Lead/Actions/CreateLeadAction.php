<?php

declare(strict_types=1);

namespace App\Application\CRM\Lead\Actions;

use App\Application\CRM\Lead\DTOs\LeadData;
use App\Domain\CRM\Lead\Entities\Lead;
use App\Domain\CRM\Lead\Repositories\LeadRepositoryInterface;
use App\Domain\CRM\Lead\Services\LeadDomainService;

class CreateLeadAction
{
    public function __construct(
        private readonly LeadRepositoryInterface $repository,
        private readonly LeadDomainService $service,
    ) {}

    public function handle(LeadData $data): Lead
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
        $entity = Lead::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
