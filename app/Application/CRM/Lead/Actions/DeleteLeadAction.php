<?php

declare(strict_types=1);

namespace App\Application\CRM\Lead\Actions;

use App\Domain\CRM\Lead\Repositories\LeadRepositoryInterface;
use App\Domain\CRM\Lead\Services\LeadDomainService;

class DeleteLeadAction
{
    public function __construct(
        private readonly LeadRepositoryInterface $repository,
        private readonly LeadDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
