<?php

declare(strict_types=1);

namespace App\Application\Procurement\Vendor\Actions;

use App\Application\Procurement\Vendor\Contracts\VendorQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListVendorAction
{
    public function __construct(
        private readonly VendorQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Procurement\Vendor\Entities\Vendor> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
