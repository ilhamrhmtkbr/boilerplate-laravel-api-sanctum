<?php

declare(strict_types=1);

namespace App\Application\Finance\TaxRate\Actions;

use App\Domain\Finance\TaxRate\Repositories\TaxRateRepositoryInterface;
use App\Domain\Finance\TaxRate\Services\TaxRateDomainService;

class DeleteTaxRateAction
{
    public function __construct(
        private readonly TaxRateRepositoryInterface $repository,
        private readonly TaxRateDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
