<?php

declare(strict_types=1);

namespace App\Application\Finance\Budget\Actions;

use App\Application\Finance\Budget\DTOs\BudgetData;
use App\Domain\Finance\Budget\Entities\Budget;
use App\Domain\Finance\Budget\Repositories\BudgetRepositoryInterface;
use App\Domain\Finance\Budget\Services\BudgetDomainService;

class UpdateBudgetAction
{
    public function __construct(
        private readonly BudgetRepositoryInterface $repository,
        private readonly BudgetDomainService $service,
    ) {}

    public function handle(int $id, BudgetData $data): Budget
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
