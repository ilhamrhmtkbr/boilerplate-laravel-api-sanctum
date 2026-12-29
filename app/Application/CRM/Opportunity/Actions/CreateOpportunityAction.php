<?php

declare(strict_types=1);

namespace App\Application\CRM\Opportunity\Actions;

use App\Application\CRM\Opportunity\DTOs\OpportunityData;
use App\Domain\CRM\Opportunity\Entities\Opportunity;
use App\Domain\CRM\Opportunity\Repositories\OpportunityRepositoryInterface;
use App\Domain\CRM\Opportunity\Services\OpportunityDomainService;

class CreateOpportunityAction
{
    public function __construct(
        private readonly OpportunityRepositoryInterface $repository,
        private readonly OpportunityDomainService $service,
    ) {}

    public function handle(OpportunityData $data): Opportunity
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
        $entity = Opportunity::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
