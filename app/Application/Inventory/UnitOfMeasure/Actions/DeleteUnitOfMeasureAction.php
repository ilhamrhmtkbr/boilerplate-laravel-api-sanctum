<?php

declare(strict_types=1);

namespace App\Application\Inventory\UnitOfMeasure\Actions;

use App\Domain\Inventory\UnitOfMeasure\Repositories\UnitOfMeasureRepositoryInterface;
use App\Domain\Inventory\UnitOfMeasure\Services\UnitOfMeasureDomainService;

class DeleteUnitOfMeasureAction
{
    public function __construct(
        private readonly UnitOfMeasureRepositoryInterface $repository,
        private readonly UnitOfMeasureDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
