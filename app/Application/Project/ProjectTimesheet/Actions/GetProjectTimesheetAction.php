<?php

declare(strict_types=1);

namespace App\Application\Project\ProjectTimesheet\Actions;

use App\Domain\Project\ProjectTimesheet\Entities\ProjectTimesheet;
use App\Domain\Project\ProjectTimesheet\Repositories\ProjectTimesheetRepositoryInterface;

class GetProjectTimesheetAction
{
    public function __construct(
        private readonly ProjectTimesheetRepositoryInterface $repository,
    ) {}

    public function handle(int $id): ProjectTimesheet
    {
        return $this->repository->findOrFail($id);
    }
}
