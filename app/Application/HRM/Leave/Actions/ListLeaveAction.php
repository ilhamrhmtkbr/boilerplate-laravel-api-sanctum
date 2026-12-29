<?php

declare(strict_types=1);

namespace App\Application\HRM\Leave\Actions;

use App\Application\HRM\Leave\Contracts\LeaveQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListLeaveAction
{
    public function __construct(
        private readonly LeaveQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Leave\Entities\Leave> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
