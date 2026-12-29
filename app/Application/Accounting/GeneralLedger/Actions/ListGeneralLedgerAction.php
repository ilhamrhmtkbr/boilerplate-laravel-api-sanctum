<?php

declare(strict_types=1);

namespace App\Application\Accounting\GeneralLedger\Actions;

use App\Application\Accounting\GeneralLedger\Contracts\GeneralLedgerQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListGeneralLedgerAction
{
    public function __construct(
        private readonly GeneralLedgerQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Accounting\GeneralLedger\Entities\GeneralLedger> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
