<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Actions;

use App\Application\Accounting\ChartOfAccount\Commands\UpdateChartOfAccountCommand;
use App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount;
use App\Domain\Accounting\ChartOfAccount\Repositories\ChartOfAccountRepositoryInterface;
use App\Domain\Accounting\ChartOfAccount\Services\ChartOfAccountDomainService;

class UpdateChartOfAccountAction
{
    public function __construct(
        private readonly ChartOfAccountRepositoryInterface $repository,
        private readonly ChartOfAccountDomainService $service,
    ) {}

    public function handle(UpdateChartOfAccountCommand $command): ChartOfAccount
    {
        $entity = $this->repository->findOrFail($command->id);

        if ($command->data->name !== null) {
            $entity->rename($command->data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
