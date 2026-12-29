<?php

declare(strict_types=1);

namespace App\Application\Sales\Quotation\Actions;

use App\Domain\Sales\Quotation\Repositories\QuotationRepositoryInterface;
use App\Domain\Sales\Quotation\Services\QuotationDomainService;

class DeleteQuotationAction
{
    public function __construct(
        private readonly QuotationRepositoryInterface $repository,
        private readonly QuotationDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
