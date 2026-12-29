<?php

declare(strict_types=1);

namespace App\Application\HRM\Attendance\Actions;

use App\Application\HRM\Attendance\Contracts\AttendanceQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListAttendanceAction
{
    public function __construct(
        private readonly AttendanceQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\HRM\Attendance\Entities\Attendance> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
