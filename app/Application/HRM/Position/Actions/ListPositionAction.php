<?php

declare(strict_types=1);

namespace App\Application\HRM\Position\Actions;

use App\Application\HRM\Position\Contracts\PositionQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListPositionAction
{
    public function __construct(
        private readonly PositionQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Position\Entities\Position> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
