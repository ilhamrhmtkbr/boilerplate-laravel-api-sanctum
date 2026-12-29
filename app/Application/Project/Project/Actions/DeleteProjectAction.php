<?php

declare(strict_types=1);

namespace App\Application\Project\Project\Actions;

use App\Domain\Project\Project\Repositories\ProjectRepositoryInterface;
use App\Domain\Project\Project\Services\ProjectDomainService;

class DeleteProjectAction
{
    public function __construct(
        private readonly ProjectRepositoryInterface $repository,
        private readonly ProjectDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
