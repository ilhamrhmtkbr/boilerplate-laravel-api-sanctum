<?php

declare(strict_types=1);

namespace App\Application\CRM\Opportunity\Actions;

use App\Application\CRM\Opportunity\DTOs\OpportunityData;
use App\Domain\CRM\Opportunity\Entities\Opportunity;
use App\Domain\CRM\Opportunity\Repositories\OpportunityRepositoryInterface;
use App\Domain\CRM\Opportunity\Services\OpportunityDomainService;

class UpdateOpportunityAction
{
    public function __construct(
        private readonly OpportunityRepositoryInterface $repository,
        private readonly OpportunityDomainService $service,
    ) {}

    public function handle(int $id, OpportunityData $data): Opportunity
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
