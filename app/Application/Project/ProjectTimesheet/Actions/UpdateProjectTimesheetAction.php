<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTimesheet\Actions;

use App\Application\Project\ProjectTimesheet\DTOs\ProjectTimesheetData;
use App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet;
use App\Domain\Project\ProjectTimesheet\Repositories\ProjectTimesheetRepositoryInterface;
use App\Domain\Project\ProjectTimesheet\Services\ProjectTimesheetDomainService;

class UpdateProjectTimesheetAction
{
    public function __construct(
        private readonly ProjectTimesheetRepositoryInterface $repository,
        private readonly ProjectTimesheetDomainService $service,
    ) {}

    public function handle(int $id, ProjectTimesheetData $data): ProjectTimesheet
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
