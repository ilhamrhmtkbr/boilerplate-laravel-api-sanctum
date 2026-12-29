<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTimesheet\Actions;

use App\Domain\Project\ProjectTimesheet\Repositories\ProjectTimesheetRepositoryInterface;
use App\Domain\Project\ProjectTimesheet\Services\ProjectTimesheetDomainService;

class DeleteProjectTimesheetAction
{
    public function __construct(
        private readonly ProjectTimesheetRepositoryInterface $repository,
        private readonly ProjectTimesheetDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
