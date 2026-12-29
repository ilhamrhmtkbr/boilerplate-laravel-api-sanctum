<?php

declare(strict_types=1);

namespace App\Application\Procurement\VendorEvaluation\Actions;

use App\Application\Procurement\VendorEvaluation\DTOs\VendorEvaluationData;
use App\Domain\Procurement\VendorEvaluation\Entities\VendorEvaluation;
use App\Domain\Procurement\VendorEvaluation\Repositories\VendorEvaluationRepositoryInterface;
use App\Domain\Procurement\VendorEvaluation\Services\VendorEvaluationDomainService;

class UpdateVendorEvaluationAction
{
    public function __construct(
        private readonly VendorEvaluationRepositoryInterface $repository,
        private readonly VendorEvaluationDomainService $service,
    ) {}

    public function handle(int $id, VendorEvaluationData $data): VendorEvaluation
    {
        $entity = $this->repository->findOrFail($id);

        if ($data->name !== null) {
            $entity->rename($data->name);
        }

        $this->service->ensureCanUpdate($entity);

        return $this->repository->save($entity);
    }
}
