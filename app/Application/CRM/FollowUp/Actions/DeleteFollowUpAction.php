<?php

declare(strict_types=1);

namespace App\Application\CRM\FollowUp\Actions;

use App\Domain\CRM\FollowUp\Repositories\FollowUpRepositoryInterface;
use App\Domain\CRM\FollowUp\Services\FollowUpDomainService;

class DeleteFollowUpAction
{
    public function __construct(
        private readonly FollowUpRepositoryInterface $repository,
        private readonly FollowUpDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
