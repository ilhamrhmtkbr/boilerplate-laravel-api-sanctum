<?php

declare(strict_types=1);

namespace App\Application\Finance\CostCenter\Actions;

use App\Application\Finance\CostCenter\DTOs\CostCenterData;
use App\Domain\Finance\CostCenter\Entities\CostCenter;
use App\Domain\Finance\CostCenter\Repositories\CostCenterRepositoryInterface;
use App\Domain\Finance\CostCenter\Services\CostCenterDomainService;

class UpdateCostCenterAction
{
    public function __construct(
        private readonly CostCenterRepositoryInterface $repository,
        private readonly CostCenterDomainService $service,
    ) {}

    public function handle(int $id, CostCenterData $data): CostCenter
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
