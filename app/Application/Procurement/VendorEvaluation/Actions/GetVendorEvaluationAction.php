<?php

declare(strict_types=1);

namespace App\Application\Procurement\VendorEvaluation\Actions;

use App\Domain\Procurement\VendorEvaluation\Entities\VendorEvaluation;
use App\Domain\Procurement\VendorEvaluation\Repositories\VendorEvaluationRepositoryInterface;

class GetVendorEvaluationAction
{
    public function __construct(
        private readonly VendorEvaluationRepositoryInterface $repository,
    ) {}

    public function handle(int $id): VendorEvaluation
    {
        return $this->repository->findOrFail($id);
    }
}
