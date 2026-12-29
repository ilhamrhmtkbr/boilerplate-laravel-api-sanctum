<?php

declare(strict_types=1);

namespace App\Application\HRM\Position\Actions;

use App\Domain\HRM\Position\Repositories\PositionRepositoryInterface;
use App\Domain\HRM\Position\Services\PositionDomainService;

class DeletePositionAction
{
    public function __construct(
        private readonly PositionRepositoryInterface $repository,
        private readonly PositionDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
