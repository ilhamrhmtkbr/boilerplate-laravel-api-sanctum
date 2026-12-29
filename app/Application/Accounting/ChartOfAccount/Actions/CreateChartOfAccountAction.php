<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Actions;

use App\Application\Accounting\ChartOfAccount\Commands\CreateChartOfAccountCommand;
use App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount;
use App\Domain\Accounting\ChartOfAccount\Repositories\ChartOfAccountRepositoryInterface;
use App\Domain\Accounting\ChartOfAccount\Services\ChartOfAccountDomainService;

class CreateChartOfAccountAction
{
    public function __construct(
        private readonly ChartOfAccountRepositoryInterface $repository,
        private readonly ChartOfAccountDomainService $service,
    ) {}

    public function handle(CreateChartOfAccountCommand $command): ChartOfAccount
    {
        $entity = ChartOfAccount::create(
            name: (string) $command->data->name,
        );

        $this->service->ensureCanCreate($entity);

        return $this->repository->save($entity);
    }
}
