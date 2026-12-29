<?php

declare(strict_types=1);

namespace App\Application\CRM\Campaign\Actions;

use App\Domain\CRM\Campaign\Repositories\CampaignRepositoryInterface;
use App\Domain\CRM\Campaign\Services\CampaignDomainService;

class DeleteCampaignAction
{
    public function __construct(
        private readonly CampaignRepositoryInterface $repository,
        private readonly CampaignDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
