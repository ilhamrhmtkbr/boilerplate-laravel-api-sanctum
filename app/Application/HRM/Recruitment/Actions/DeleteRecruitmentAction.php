<?php

declare(strict_types=1);

namespace App\Application\HRM\Recruitment\Actions;

use App\Domain\HRM\Recruitment\Repositories\RecruitmentRepositoryInterface;
use App\Domain\HRM\Recruitment\Services\RecruitmentDomainService;

class DeleteRecruitmentAction
{
    public function __construct(
        private readonly RecruitmentRepositoryInterface $repository,
        private readonly RecruitmentDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
