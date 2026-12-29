<?php

declare(strict_types=1);

namespace App\Application\Inventory\UnitOfMeasure\Actions;

use App\Application\Inventory\UnitOfMeasure\DTOs\UnitOfMeasureData;
use App\Domain\Inventory\UnitOfMeasure\Entities\UnitOfMeasure;
use App\Domain\Inventory\UnitOfMeasure\Repositories\UnitOfMeasureRepositoryInterface;
use App\Domain\Inventory\UnitOfMeasure\Services\UnitOfMeasureDomainService;

class UpdateUnitOfMeasureAction
{
    public function __construct(
        private readonly UnitOfMeasureRepositoryInterface $repository,
        private readonly UnitOfMeasureDomainService $service,
    ) {}

    public function handle(int $id, UnitOfMeasureData $data): UnitOfMeasure
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
