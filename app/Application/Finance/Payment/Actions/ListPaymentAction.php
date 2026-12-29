<?php

declare(strict_types=1);

namespace App\Application\Finance\Payment\Actions;

use App\Application\Finance\Payment\Contracts\PaymentQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPaymentAction
{
    public function __construct(
        private readonly PaymentQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Finance\Payment\Entities\Payment> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
