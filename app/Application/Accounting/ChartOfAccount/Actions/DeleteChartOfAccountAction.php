<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Actions;

use App\Application\Accounting\ChartOfAccount\Commands\DeleteChartOfAccountCommand;
use App\Domain\Accounting\ChartOfAccount\Repositories\ChartOfAccountRepositoryInterface;
use App\Domain\Accounting\ChartOfAccount\Services\ChartOfAccountDomainService;

class DeleteChartOfAccountAction
{
    public function __construct(
        private readonly ChartOfAccountRepositoryInterface $repository,
        private readonly ChartOfAccountDomainService $service,
    ) {}

    public function handle(DeleteChartOfAccountCommand $command): void
    {
        $entity = $this->repository->findOrFail($command->id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
