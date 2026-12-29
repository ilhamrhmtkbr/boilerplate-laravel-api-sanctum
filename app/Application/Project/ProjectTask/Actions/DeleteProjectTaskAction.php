<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTask\Actions;

use App\Domain\Project\ProjectTask\Repositories\ProjectTaskRepositoryInterface;
use App\Domain\Project\ProjectTask\Services\ProjectTaskDomainService;

class DeleteProjectTaskAction
{
    public function __construct(
        private readonly ProjectTaskRepositoryInterface $repository,
        private readonly ProjectTaskDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
