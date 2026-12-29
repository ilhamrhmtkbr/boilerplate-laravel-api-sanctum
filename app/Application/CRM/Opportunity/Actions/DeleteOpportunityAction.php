<?php

declare(strict_types=1);

namespace App\Application\CRM\Opportunity\Actions;

use App\Domain\CRM\Opportunity\Repositories\OpportunityRepositoryInterface;
use App\Domain\CRM\Opportunity\Services\OpportunityDomainService;

class DeleteOpportunityAction
{
    public function __construct(
        private readonly OpportunityRepositoryInterface $repository,
        private readonly OpportunityDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
