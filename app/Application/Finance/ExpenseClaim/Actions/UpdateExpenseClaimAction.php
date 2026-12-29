<?php

declare(strict_types=1);

namespace App\Application\Finance\ExpenseClaim\Actions;

use App\Application\Finance\ExpenseClaim\DTOs\ExpenseClaimData;
use App\Domain\Finance\ExpenseClaim\Entities\ExpenseClaim;
use App\Domain\Finance\ExpenseClaim\Repositories\ExpenseClaimRepositoryInterface;
use App\Domain\Finance\ExpenseClaim\Services\ExpenseClaimDomainService;

class UpdateExpenseClaimAction
{
    public function __construct(
        private readonly ExpenseClaimRepositoryInterface $repository,
        private readonly ExpenseClaimDomainService $service,
    ) {}

    public function handle(int $id, ExpenseClaimData $data): ExpenseClaim
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
