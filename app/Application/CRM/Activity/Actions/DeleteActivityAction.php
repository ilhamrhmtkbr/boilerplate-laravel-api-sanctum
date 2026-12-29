<?php

declare(strict_types=1);

namespace App\Application\CRM\Activity\Actions;

use App\Domain\CRM\Activity\Repositories\ActivityRepositoryInterface;
use App\Domain\CRM\Activity\Services\ActivityDomainService;

class DeleteActivityAction
{
    public function __construct(
        private readonly ActivityRepositoryInterface $repository,
        private readonly ActivityDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
