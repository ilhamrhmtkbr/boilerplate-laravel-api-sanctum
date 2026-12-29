<?php

declare(strict_types=1);

namespace App\Application\Accounting\TrialBalance\Actions;

use App\Domain\Accounting\TrialBalance\Entities\TrialBalance;
use App\Domain\Accounting\TrialBalance\Repositories\TrialBalanceRepositoryInterface;

class GetTrialBalanceAction
{
    public function __construct(
        private readonly TrialBalanceRepositoryInterface $repository,
    ) {}

    public function handle(int $id): TrialBalance
    {
        return $this->repository->findOrFail($id);
    }
}
