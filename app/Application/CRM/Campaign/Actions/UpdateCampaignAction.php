<?php

declare(strict_types=1);

namespace App\Application\CRM\Campaign\Actions;

use App\Application\CRM\Campaign\DTOs\CampaignData;
use App\Domain\CRM\Campaign\Entities\Campaign;
use App\Domain\CRM\Campaign\Repositories\CampaignRepositoryInterface;
use App\Domain\CRM\Campaign\Services\CampaignDomainService;

class UpdateCampaignAction
{
    public function __construct(
        private readonly CampaignRepositoryInterface $repository,
        private readonly CampaignDomainService $service,
    ) {}

    public function handle(int $id, CampaignData $data): Campaign
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
