<?php

declare(strict_types=1);

namespace App\Application\Accounting\TrialBalance\Actions;

use App\Application\Accounting\TrialBalance\DTOs\TrialBalanceData;
use App\Domain\Accounting\TrialBalance\Entities\TrialBalance;
use App\Domain\Accounting\TrialBalance\Repositories\TrialBalanceRepositoryInterface;
use App\Domain\Accounting\TrialBalance\Services\TrialBalanceDomainService;

class UpdateTrialBalanceAction
{
    public function __construct(
        private readonly TrialBalanceRepositoryInterface $repository,
        private readonly TrialBalanceDomainService $service,
    ) {}

    public function handle(int $id, TrialBalanceData $data): TrialBalance
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
