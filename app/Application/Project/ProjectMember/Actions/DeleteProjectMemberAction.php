<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectMember\Actions;

use App\Domain\Project\ProjectMember\Repositories\ProjectMemberRepositoryInterface;
use App\Domain\Project\ProjectMember\Services\ProjectMemberDomainService;

class DeleteProjectMemberAction
{
    public function __construct(
        private readonly ProjectMemberRepositoryInterface $repository,
        private readonly ProjectMemberDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
