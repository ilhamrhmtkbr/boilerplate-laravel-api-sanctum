<?php

declare(strict_types=1);

namespace App\Application\Procurement\VendorEvaluation\Actions;

use App\Application\Procurement\VendorEvaluation\Contracts\VendorEvaluationQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListVendorEvaluationAction
{
    public function __construct(
        private readonly VendorEvaluationQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Procurement\VendorEvaluation\Entities\VendorEvaluation> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
