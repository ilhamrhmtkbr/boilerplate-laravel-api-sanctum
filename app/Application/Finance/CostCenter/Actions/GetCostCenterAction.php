<?php

declare(strict_types=1);

namespace App\Application\Finance\CostCenter\Actions;

use App\Domain\Finance\CostCenter\Entities\CostCenter;
use App\Domain\Finance\CostCenter\Repositories\CostCenterRepositoryInterface;

class GetCostCenterAction
{
    public function __construct(
        private readonly CostCenterRepositoryInterface $repository,
    ) {}

    public function handle(int $id): CostCenter
    {
        return $this->repository->findOrFail($id);
    }
}
