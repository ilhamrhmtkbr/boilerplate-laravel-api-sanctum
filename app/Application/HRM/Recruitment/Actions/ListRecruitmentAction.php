<?php

declare(strict_types=1);

namespace App\Application\HRM\Recruitment\Actions;

use App\Application\HRM\Recruitment\Contracts\RecruitmentQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListRecruitmentAction
{
    public function __construct(
        private readonly RecruitmentQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Recruitment\Entities\Recruitment> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
