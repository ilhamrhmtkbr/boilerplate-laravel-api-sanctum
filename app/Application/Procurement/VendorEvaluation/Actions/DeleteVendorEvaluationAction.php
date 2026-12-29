<?php

declare(strict_types=1);

namespace App\Application\Procurement\VendorEvaluation\Actions;

use App\Domain\Procurement\VendorEvaluation\Repositories\VendorEvaluationRepositoryInterface;
use App\Domain\Procurement\VendorEvaluation\Services\VendorEvaluationDomainService;

class DeleteVendorEvaluationAction
{
    public function __construct(
        private readonly VendorEvaluationRepositoryInterface $repository,
        private readonly VendorEvaluationDomainService $service,
    ) {}

    public function handle(int $id): void
    {
        $entity = $this->repository->findOrFail($id);

        $this->service->ensureCanDelete($entity);

        $this->repository->delete($entity);
    }
}
