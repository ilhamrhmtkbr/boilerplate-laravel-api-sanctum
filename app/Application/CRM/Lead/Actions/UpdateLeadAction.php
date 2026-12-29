<?php

declare(strict_types=1);

namespace App\Application\CRM\Lead\Actions;

use App\Application\CRM\Lead\DTOs\LeadData;
use App\Domain\CRM\Lead\Entities\Lead;
use App\Domain\CRM\Lead\Repositories\LeadRepositoryInterface;
use App\Domain\CRM\Lead\Services\LeadDomainService;

class UpdateLeadAction
{
    public function __construct(
        private readonly LeadRepositoryInterface $repository,
        private readonly LeadDomainService $service,
    ) {}

    public function handle(int $id, LeadData $data): Lead
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
