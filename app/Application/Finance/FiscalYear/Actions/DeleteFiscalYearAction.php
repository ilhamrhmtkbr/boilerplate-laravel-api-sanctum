<?php

declare(strict_types=1);

namespace App\Application\Finance\FiscalYear\Actions;

use App\Domain\Finance\FiscalYear\Repositories\FiscalYearRepositoryInterface;
use App\Domain\Finance\FiscalYear\Services\FiscalYearDomainService;

class DeleteFiscalYearAction
{
    public function __construct(
        private readonly FiscalYearRepositoryInterface $repository,
        private readonly FiscalYearDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
