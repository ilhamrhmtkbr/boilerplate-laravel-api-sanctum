<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMember\Actions;

use App\Application\Project\ProjectMember\DTOs\ProjectMemberData;
use App\Domain\Project\ProjectMember\Entities\ProjectMember;
use App\Domain\Project\ProjectMember\Repositories\ProjectMemberRepositoryInterface;
use App\Domain\Project\ProjectMember\Services\ProjectMemberDomainService;

class UpdateProjectMemberAction
{
    public function __construct(
        private readonly ProjectMemberRepositoryInterface $repository,
        private readonly ProjectMemberDomainService $service,
    ) {}

    public function handle(int $id, ProjectMemberData $data): ProjectMember
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
