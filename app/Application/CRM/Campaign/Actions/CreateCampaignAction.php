<?php

declare(strict_types=1);

namespace App\Application\CRM\Campaign\Actions;

use App\Application\CRM\Campaign\DTOs\CampaignData;
use App\Domain\CRM\Campaign\Entities\Campaign;
use App\Domain\CRM\Campaign\Repositories\CampaignRepositoryInterface;
use App\Domain\CRM\Campaign\Services\CampaignDomainService;

class CreateCampaignAction
{
    public function __construct(
        private readonly CampaignRepositoryInterface $repository,
        private readonly CampaignDomainService $service,
    ) {}

    public function handle(CampaignData $data): Campaign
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
        $entity = Campaign::create(
            name: (string) $data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
