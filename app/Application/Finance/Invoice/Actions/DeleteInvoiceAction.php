<?php

declare(strict_types=1);

namespace App\Application\Finance\Invoice\Actions;

use App\Domain\Finance\Invoice\Repositories\InvoiceRepositoryInterface;
use App\Domain\Finance\Invoice\Services\InvoiceDomainService;

class DeleteInvoiceAction
{
    public function __construct(
        private readonly InvoiceRepositoryInterface $repository,
        private readonly InvoiceDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
