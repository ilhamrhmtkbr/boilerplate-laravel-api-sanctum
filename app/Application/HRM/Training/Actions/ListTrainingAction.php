<?php

declare(strict_types=1);

namespace App\Application\HRM\Training\Actions;

use App\Application\HRM\Training\Contracts\TrainingQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListTrainingAction
{
    public function __construct(
        private readonly TrainingQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Training\Entities\Training> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
