<?php

declare(strict_types=1);

namespace App\Application\Project\Project\Actions;

use App\Application\Project\Project\DTOs\ProjectData;
use App\Domain\Project\Project\Entities\Project;
use App\Domain\Project\Project\Repositories\ProjectRepositoryInterface;
use App\Domain\Project\Project\Services\ProjectDomainService;

class UpdateProjectAction
{
    public function __construct(
        private readonly ProjectRepositoryInterface $repository,
        private readonly ProjectDomainService $service,
    ) {}

    public function handle(int $id, ProjectData $data): Project
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
