<?php

declare(strict_types=1);

namespace App\Application\Accounting\GeneralLedger\Actions;

use App\Domain\Accounting\GeneralLedger\Repositories\GeneralLedgerRepositoryInterface;
use App\Domain\Accounting\GeneralLedger\Services\GeneralLedgerDomainService;

class DeleteGeneralLedgerAction
{
    public function __construct(
        private readonly GeneralLedgerRepositoryInterface $repository,
        private readonly GeneralLedgerDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
