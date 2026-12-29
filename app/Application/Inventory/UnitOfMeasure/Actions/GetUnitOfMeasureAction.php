<?php

declare(strict_types=1);

namespace App\Application\Inventory\UnitOfMeasure\Actions;

use App\Domain\Inventory\UnitOfMeasure\Entities\UnitOfMeasure;
use App\Domain\Inventory\UnitOfMeasure\Repositories\UnitOfMeasureRepositoryInterface;

class GetUnitOfMeasureAction
{
    public function __construct(
        private readonly UnitOfMeasureRepositoryInterface $repository,
    ) {}

    public function handle(int $id): UnitOfMeasure
    {
        return $this->repository->findOrFail($id);
    }
}
